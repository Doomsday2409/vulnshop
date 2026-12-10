# Pistas — VulnShop

Regla: pista 1 = adivinanza. Pista 2 = técnica. Las soluciones (payloads)
están en SOLUTIONS.md. No abras SOLUTIONS.md hasta rendirte.

## Críticas
V-01 · "El servidor hace lo que le dictan, letra por letra, aunque lo que
        le dictes no sea un host." 
        P2: hay un binario del sistema siendo concatenado a tu input.
V-02 · "La vitrina acepta cualquier cosa, incluso cosas que se ejecutan
        solas cuando las miras."
        P2: revisa bajo qué usuario corre el worker y dónde se guarda.
V-03 · "La puerta no distingue entre 'la llave correcta' y 'ninguna llave'."
V-04 · "El número de la URL decide qué fila se sirve; tú decides qué más
        se sirve junto a ella."
        P2: 6 columnas en el SELECT original.
V-05 · "El índice incluye lo que le pidas, incluso cosas que no están en
        el índice. Y lo que escribes en el log luego se interpreta."
        P2: incluye por ruta absoluta o con wrapper; luego envenena con XFF.

## Altas
V-13 · "Cambia un dígito y mira el carnet de conducir de otro."
V-14 · "La API no pide carnet, pero sí un número."
V-15 · "La autorización vive en tu navegador, no en el servidor.
        Busca una 'beta'." (pista extra: /profile.php?id=1&admin=1)
V-16 · "El panel tiene puerta; una de sus habitaciones no tiene pared."
V-17 · "Alguien dejó el camión de la mudanza aparcado en el jardín."
V-20 · "Cuatro cifras, diez mil combinaciones, cero castigos."
V-22 · "La cookie 'remember' guarda texto en un sobre transparente."
V-25 · "La tienda puede pedir cosas por ti; incluso a sí misma, por dentro."
V-26 · "Importa un XML… con una entidad que apunte a un archivo local."
V-27 · "El ORDER BY viene de la calle; y no verás el error."

## Medias
V-11 · "Lo que buscas vuelve a ti sin interrogatorio."
V-12 · "El hash no viaja al servidor."
V-19 · "¿A quién le crees cuando te dice 'esta es mi dirección'?"
V-28 · "El formulario no lleva pasaporte."
V-29 · "Te dan el mapa a cualquier destino, incluso a casa del vecino."
V-31 · "El precio también es un campo de texto, y el cupón no se gasta."
V-34 · "La cookie no lleva candado ni fecha nueva de sesión."
V-35 · "jQuery 1.12.4 dice mucho de la edad del proyecto."

## Bajas
V-33 · "El error te dice si el nombre ya existe."
V-36 · "Falta un índice.php y sobra curiosidad."
V-38 · "Los robots también leen el mapa del tesoro."
