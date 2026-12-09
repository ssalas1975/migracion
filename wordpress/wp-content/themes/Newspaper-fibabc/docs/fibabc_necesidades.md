# FibAbc
## Lineas principales
###### Alcance del documento
En este documento se detallan los puntos principales imprescindibles para arrancar con el festival iberoamericano de cortometrajes de Abc.

Este documento no alcanza el detalle técnico, pero si las necesidades de cada una de las partes.

### Ficha de video Front
###### Login de gigya
En la cabecera se ha de implementar y dar estilos al login de gigya, similar al que tenemos actualmente en Abc. El usuario podrá registrarse y logarse desde este punto para que pueda votar y comentar en la ficha del corto.
###### Video
Se debe mostrar el player de brightcove con el video del cortometraje, con posibilidad de poner cortinilla y publicidad.
###### Atributos del Video
Se deben mostrar los atributos del video sobre la maqueta: Director, reparto, duración, fechas, etc.
###### Categorias y géneros
En la parte superior de la ficha se deben mostrar tanto la categoría como el género, y deben ser clickables y funcionar como filtros rápidos.
###### Comentarios
Bajo la ficha se debe poder comentar a través del widget de gigya.
###### Compartir
Funcionalidades de compartir en RRSS, correo y whatsapp.
###### Votación
El usuario debe estar logado para poder votar de 1 a 5 estrellas. Tras votar debe ver en las estadísticas el cambio de votos.

La votación comprende la gestión desde la herramienta de votación, alta del candidato y comunicación con la herramienta para votar y recoger las estadísticas de un un solo candidato o un listado de candidatos. La seguridad es el punto más importante para poder limitar las veces que vota un usuario. Se integrará tambén un recaptcha.

###### Estadísticas
Bajo la votación deben aparecer las estadísticas de cuantas veces se ha visto, cuantas veces se ha reproducido (por confirmar) y cuantos votos lleva.

Esta parte comprende la gestión con metrics/stats para llevar las estadísticas de páginas vistas y recogerlas tanto para una sola página como un listado de los más vistos. Aún no se ha confirmado, pero hasta ahora también se mostraban las estadísticas de brightcove, si finalmente se implementan, se ha de desarrollar la gestión con el api de estadísiticas de Brightcove.

### Ficha de video SEO, Analítica y otros

###### Metas estandar
viewport, lang, title, description, robots, date, keywords, etc.

###### Metas redes sociales
Metas og, twitter, etc.
###### Analítica
Comscore, dtm, etc

Esta parte comprende la adaptación del plugin actual de analítica para wordpress de la casa o bien establecer el mismo sistema de métrica de Abc con Nibara


### Inscripción concurso
###### Formulario de registro
El concursante debe poder registrarse como usuario interno de wp. Comprende la inserción y logado automático tras el registro, así como una serie de validaciones de email, contraseñas, y campos obligatorios. Dependiendo de la categoría que elija, se redirecionará a la inscripción de cortometraje o icorto.

Inicialmente no se envía correo de bienvenida, si es necesario, habrá que maquetar un correo y definir como será su envío.
###### Formulario de login
El concursante que ya se haya registrado anteriormente, de poder logarse con su usuario y contraseña. Podrá elegir la categoría, y al igual que el registro, dependiendo de lo que elija, será redireccionado a la inscripción correspondiente.
###### Formulario de inscripcion cortometraje
El concursante debe poder inscribir su cortometraje introduciendo todos los datos requeridos y opcionales. También debe poder subir un fotograma del cortometraje.

Esta parte comprende la gestión del alta de cortometraje en worpress y en la herramienta de concursos en modo inactivo para que el personal de fibabc pueda validar la información y el video. Hay que determinar si es necesario integrar el player en el backend de wordpress.
###### Formulario de inscripcion icorto
El concursante debe poder inscribir su icorto, que a diferencia del cortometraje, cuenta con una subida de video a brightcove.
Por lo demás, es muy similar al formulario de cortometrajes, teniendo que ser un formulario distinto por la posibilidad de que sus campos puedan ser distintos.

Esta parte comprende la gestión de la subida del video a brightcove con su correcto etiquetado.
###### Envío de correos
Tras la inscripción se debe mandar un correo distinto tanto si es cortometraje como si es icorto, ya que en el primer caso vienen las instrucciones de envío.


### Módulos
###### Texto
Modulo columna C solo con texto
###### Foto y texto
Modulo columna C con foto y texto
###### Video y texto
Modulo columna C con video y texto (player integrado)
###### Patrocinio
Modulo columna C con foto para un patrocinio
###### Publicidad
Modulo columna C para posición publicitaria. Esta parte comprende la integracion de GDP
###### Estadisticas los más vistos
Modulo columna C con las estadisticas de stats. (2x cortos y icortos
###### Estadisticas los más votados
Modulo columna C con las estadisticas de la herramienta de votación. (2x cortos y icortos)
###### Estadisticas los más valorados
Modulo columna C con las estadisticas de la herramienta de votación. (2x cortos y icortos)

### Bases
###### Bases legales cortos e icortos
Página con el texto de las bases legales tanto de cortos como de icortos, se puede implementar alguna función para la facilidad visual, pero lo más importante es que sea editable por el equipo de fibabc.

### Portadas
###### Portada Cortometrajes, icortos, invitados
Portadas de construcción manual para poder elegir que videos aparecen.
###### Portada Noticias
Portada de listado de noticias con paginación.
###### Portada Blog
Portada de listado de entradas de blog con paginación.

### Ediciones anteriores
###### Infraestructura redirección
Dado que son sistemas distinto wordpress y contento. Se deben gestionar las presentaciones de las páginas de ambos sistemas desde la petición, siendo mapeados los casos comunes de cada sistema, evaluando las peticiones a nivel de servidor web y redireccionando las que sean del sistema antiguo a contento.

Esta parte comprende peticiones a Infraestructura y muchas pruebas.

Existe otra parte que también es necesario integrar, la de los futuros años de fibabc en wordpress al estilo coche del año.

### Buscador
###### Campos de busqueda, filtros
El usuario tiene que ser capaz de buscar cualquier video con uno o más campos (actualmente 4 campos y 5 checks, habría que reducirlo).
###### Resultados propios, de links internos, paginación
Resultados en forma de listado con el fotograma y algunos de los atributos del video.
###### Filtros rápidos
Botones de filtros rápidos (Z-A | Fecha | Más Accesos | Más Vistos | Más Votados | Mejor Valorados | Ranking 30 más Vistos)
