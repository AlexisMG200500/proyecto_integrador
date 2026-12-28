<?php

return [
    'required' => 'El campo :attribute es obligatorio.',
    'string' => 'El campo :attribute debe ser texto.',
    'array' => 'El campo :attribute no es válido.',
    'email' => 'El campo :attribute debe ser un correo válido.',
    'integer' => 'El campo :attribute debe ser un número entero.',
    'numeric' => 'El campo :attribute debe ser un número.',
    'unique' => 'El valor de :attribute ya está registrado.',
    'exists' => 'El valor de :attribute no existe.',
    'in' => 'El valor de :attribute no es válido.',
    'distinct' => 'El :attribute está repetido.',
    'confirmed' => 'Las contraseñas no coinciden.',
    'min' => [
        'numeric' => 'El campo :attribute debe ser al menos :min.',
        'string' => 'El campo :attribute debe tener al menos :min caracteres.',
        'array' => 'Agrega al menos :min en :attribute.',
    ],
    'max' => [
        'numeric' => 'El campo :attribute no puede ser mayor que :max.',
        'string' => 'El campo :attribute no puede tener más de :max caracteres.',
    ],

    // Nombres que se muestran en los mensajes
    'attributes' => [
        'email' => 'correo',
        'password' => 'contraseña',
        'telefono' => 'teléfono',
        'direccion' => 'dirección',
        'caracteristicas' => 'características',
        'descripcion' => 'descripción',
        'cliente_id' => 'cliente',
        'empleado_id' => 'empleado',
        'categoria_id' => 'categoría',
        'usuario_id' => 'cuenta de usuario',
        'productos.*.producto_id' => 'producto',
        'productos.*.cantidad' => 'cantidad',
    ],
];
