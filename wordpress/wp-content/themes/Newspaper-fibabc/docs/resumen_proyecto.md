# Resumen proyecto Rediseño FIBABC

### Alcance del documento

Este documento trata de resumir todo lo que se ha trabajado en el proyecto del rediseño de FibAbc para poder retormarlo en cualquier momento.

Las partes principales son:
* **Wordpress:** Accesos y plantilla
* **Child Theme: Estructura del proyecto** Estructura general
* **Integracion Voonto:** Configuracion y scripts
* **Tipos de contenido y campos personalizados:** Cortometrajes, icortos, etc.
* **Formularios con contact form 7:** Registro, login e inscripción
* **ChromePhp:** integración de logs
* **Herramienta de votaciones:** Métodos básicos
* **Otras consideraciones**

A continuación se detallan cada una de las partes.

___

### Wordpress: Accesos y plantillas

El entorno de Wordpress de desarrollo y preproducción es el mismo, montado en multisite en la plataforma común de wordpress. El proveedor del entorno es Sebastián Salas, que además nos ha ayudado con cualquier duda.

Es posible montar un entorno local, pero no con el proyecto del repositorio, porque requiere de demasiadas configuraciones que solo existen en PRE, pero si que se puede montar un wordpress limpio en local y configurar el tema, plugins, etc para que se pueda desarrollar de una forma mas rápida. Puede funcionar con nginx y PHP 7.1, pero hay que modificar alguno errores que existen en los plugins de la casa para que pase por PHP 7.1.

###### Detalles y accesos:
* versión actual es la 4.8.2
* url backend: https://prems-abc.srv.vocento.in/fibabc/wp-admin
* url frontend: http://des-fibabc.abc.es
* repositorio: https://bitbucket.vocento.com/scm/wpms/abc.git
* jenkins de DES/PRE: https://jenkins.srv.vocento.in/jenkins/job/VOC_MS_ABC_PRE/

(Usuarios y contrasñas consultar a Sebastián Salas)

###### Plugins
Utilizamos una serie de plugins de la casa y otros de terceros, a continuación la lista de los imprescindibles:
* Custom Field Suite: Versión 2.5.7
* Formulario de Contacto 7: Versión 4.1
* tagDiv Composer: Versión 1.0
* Vocento Analytics: Versión 1.0
* Vocento Brightcove: Versión 1.0

###### Theme
Usamos un tema de pago, aquí la url de detalles y demo: https://themeforest.net/item/newspaper/5489609

Este tema completa muchos de los componentes necesario directamente, sin necesidad de maquetar nada, a excepción de la ficha del video, que no se ha encontrado una forma directa de hacerlo con wordpress y se ha decidico diseñar y maquetar al margen para luego ser integrada como plantilla en el theme.

Se ha creado un child theme para poder llevar todo el desarrollo sin alterar el theme principal, por si hay actualizaciones. El child theme se llama Newspaper-fibabc.

___

### Child Theme: Estructura del proyecto

La estructura del proyecto es la siguiente:
```
wp-content/themes/Newspaper-fibabc/
├── fibabac_includes
│   ├── config
│   │   ├── config.des.php
│   │   ├── config.pro.php
│   │   ├── javascripts.php
│   │   └── layoutConfig.php
│   ├── controller
│   │   ├── adminMetaUserController.php
│   │   ├── inscripcionFormController.php
│   │   ├── inscripcionPageController.php
│   │   ├── loginFormController.php
│   │   └── registroFormControler.php
│   ├── lib
│   │   ├── chromePhp.php
│   │   └── tools.php
│   ├── repository
│   │   └── postRepository.php
│   └── validation
│       ├── inscripcionValidation.php
│       ├── loginValidation.php
│       └── registroValidations.php
├── functions.php
├── js
│   ├── fibabc-init.js
│   ├── jquery.inview.min.js
│   └── logger.min.js
├── loop-single-common-video.php
├── parts
│   └── header
│       └── top-widget.php
├── single-cortometrajes.php
├── single-icortos.php
├── single-invitados.php
└── style.css
```

A continuación se explica el contenido de la estructura:

```
config
├── config.des.php
├── config.pro.php
├── javascripts.php
└── layoutConfig.php
```
###### Archivos `config.des` y `config.pro`

Los archivos de configuraion `config.des` y `config.pro` simplemente contienen un array de configuracion con parámetros distintos entre entornos. Estos archivos serán cargados dependiendo de la variable de entorno `$_ENV` desde los archivos de arranque `javascripts` y `layoutConfig`

###### Archivo `javascripts`:
```php
<?php

function load_custom_scripts()
{
    // load config file
    $configFile = 'config.' . strtolower($_ENV["ENVIRON"]) . '.php';
    include $configFile;
    if (!isset($config)) {
        throw new Exception('can not load config file: ' . $configFile);
    }

    $cacheKeyVersion = time();

    wp_register_script('vendors-head', $config['path']['vendors-head'], array(), null, false);
    wp_register_script('voonto', $config['path']['voonto'], array(), null, true);
    wp_register_script('fibabc-init', $config['path']['fibabc-init'], array(), $cacheKeyVersion, true);
    wp_register_script('video-player', $config['path']['video-player'], array(), null, true);
    wp_register_script('jquery-inview', $config['path']['jquery-inview'], array(), null, true);
    wp_register_script('jquery-lazyload', $config['path']['jquery-lazyload'], array(), null, true);

    wp_enqueue_script('vendors-head');
    wp_enqueue_script('voonto');
    wp_enqueue_script('fibabc-init');
    wp_enqueue_script('video-player');
    wp_enqueue_script('jquery-inview');
    wp_enqueue_script('jquery-lazyload');
}

add_filter('wp_enqueue_scripts', 'load_custom_scripts', 0);
```
Como puede verse se carga el archivo de configuración y a continuación se registran y lanzan todos los scripts necesarion, Voonto incluido, cuyo arranque veremos más adelante. Se lanza con el filtro `load_custom_scripts`.

###### Archivo `layoutConfig`

El archivo `layoutConfig` solo contiene un objeto de javascript con las configuraciones necesarias para que funcionen las librerías transversales como vocUser o Video-Player. Se lanza en el hook de `head`

```php
<?php

function layout_config()
{
    // load config file
    $configFile = 'config.' . strtolower($_ENV["ENVIRON"]) . '.php';
    include $configFile;
    if (!isset($config)) {
        throw new Exception('can not load config file: ' . $configFile);
    }

    ?>
    <script>
        window.vocento = {
            site: {
                env: 'des',
                group: 'abc',
                subdomain: 'fibabc',
                tlddomain: 'abc.es',
                media: 'abc'
            },
            config: {
                fibabc: {
                    loggerPath: "<?php echo $config['path']['logger']; ?>",
                    vocUserPath: "<?php echo $config['path']['voc-user']; ?>",
                    commentsPath: "<?php echo $config['path']['comments']; ?>",
                    environ: "<?php echo $_ENV["ENVIRON"]; ?>"
                },
                vocuser: {
                    comments: {
                        options: {categoryID: 'abcdigital'},
                        templatesUrl: "<?php echo $config['path']['templates-url']; ?>"
                    }
                },
                multimedia: {
                    videoplayer: {serviceUrl: "//des-api-video-player.vocento.com"}
                }
            }
        };
    </script>
    <?php
}

add_action('wp_head', 'layout_config');
```

```
controller
├── adminMetaUserController.php
├── inscripcionFormController.php
├── inscripcionPageController.php
├── loginFormController.php
└── registroFormControler.php
```

###### Archivo `adminMetaUserController`
Este archivo contiene una serie de funciones para poder ver y editar los campos personalizado del usuario (metas de usuario). Es un código público, se ha copiado y modificado para el proyecto.

###### Archivo `inscripcionPageController`
Este archivo controla el acceso a las páginas de inscripción, si el usuario no está logado, redirige hacia el login.

###### Archivos `registroFormControler`,`loginFormController`,`inscripcionFormController`
Son los controladores de los formulario. Capturan el evento de contact form 7 llamado `wpcf7_before_send_mail` y actuan sobre cada uno de los envíos del formulario.

En el caso de registro, se crea un usuario de wordpress con un numero de metas. El login comprueba que ese usuario existe, y el de inscripción guarda un custom post type determinado (hasta ahora solo cortometrajes) con una serie de campos personalizados. Todos los formularios de CF7 son ajax y al terminar hacen una redirección a la siguiente página: Login -> inscripción, Registro -> inscripción, Inscripción -> Gracias.

Aquí no encontraremos las validaciones, ya que se encuentran en otra parte de la estructura.

```
lib
├── chromePhp.php
└── tools.php
```
###### Archivos `chromePhp` y `tools`
chromePhp es una librería de terceros y sirve para tirar logs a través de la consola del chrome. Se ha adaptado para que solo funcione en los entornos de DES y PRE o solo con el parametro `?fibabc_debug=1` en la url.
Es muy  útil, pero al usar las cabeceras de la petición, está limitada, por lo que no debemos abusar de ella metiendo objetos grandes.

tools son funciones que no tienen cabida en otro sitio, por ejemplo, un shortcode para alterar el contenido de CF7 y poner los campos de contraseña.

```
repository
└── postRepository.php
```

###### Archivo `postRepository`
Contiene funciones de busquede da posts customizadas.

```
validation
├── inscripcionValidation.php
├── loginValidation.php
└── registroValidations.php
```

###### Archivos `inscripcionValidation`, `loginValidation` y `registroValidations`
Son las validaciones, actuan sobre un hook antes que lleguen a los controladores, y justo después de las validaciones nativas de CF7. Son validaciones extra específicas que CF7 no ofrece.

###### Archivo `functions`
Este suele ser el principal de todo el contenido, pero en este proyecto las funcionalidades distintas cuentan con su propio archivo. `functions` solo se  dedica a hacer todos los includes que necesita.

```
js
|── fibabc-init.js
├── jquery.inview.min.js
└── logger.min.js
```

###### Archivos `js`
Son los js's de la parte frontal, `logger` e `inview` son librerías de terceros, `logger` es un tipo monolog para js e `inview`, la librería de jquery para manejar el viewport, es necesaria para que funcionen los vendors de Voonto.

`fibabc-init` controla el arranque de Voonto iniciando primero el logger, luego vocUser y finalmente los comentarios. La carga es a base de promesas para que todo se cargue en su secuencia correcta.

###### Resto de Archivos
El resto son plantillas modificadas esperando la maqueta para adaptarlas al contenido.

___

### Integracion Voonto: Configuracion y scripts
Se ha integrado Voonto con dificultad por la limitacion de jQuery a la version 1.12.4, si la subimos dejan de funcionar muchos scripts de la página, por lo que después de muchas dificultades, se ha llegado a un punto en el que Voonto queda integrado.

Como se puede ver en el arcivo de carga de javascripts, el orden de carga es el siguiente:
* vendors-head se carga en la cabecera
* voonto, fibabc-init, video-player, jquery-inview y jquery-lazyload se cargan el el pie
* se usa la version de jquery 1.12.4 que trae el tema para que todo sea compatible.

```php
wp_register_script('vendors-head', $config['path']['vendors-head'], array(), null, false);
wp_register_script('voonto', $config['path']['voonto'], array(), null, true);
wp_register_script('fibabc-init', $config['path']['fibabc-init'], array(), $cacheKeyVersion, true);
wp_register_script('video-player', $config['path']['video-player'], array(), null, true);
wp_register_script('jquery-inview', $config['path']['jquery-inview'], array(), null, true);
wp_register_script('jquery-lazyload', $config['path']['jquery-lazyload'], array(), null, true);
```
En el entorno local no he conseguido que funcione, Voonto me da un error y no aparece por ninguna parte, habría que consultar con ivan.

Se ha integrado un sistema de logs para js con js-logger, solo estará disponible si se pasa el parámetro `?fibac_debug=1`.

Quedan integrados el player de brightcove, el login-registro de gigya (en la cabecera) y los comentarios.

___

### Tipos de contenido y campos personalizados: Cortometrajes, icortos, etc.

Para poder organizar bien el contenido se han creado 5 custom types, Cortometrajes, icortos, Invitados, noticias y blog.

Cortometrajes, icortos e invitados cuentan con una serie de custom fields comunes, noticias y blog no, son simples posts.

Para los custom fields se han usado multiples tipos de campos, entre ellos los más interesantes son los de tipo lista, que cuentan con una clave-valor que no viene en las instrucciones del plugin.
Se usan los dos puntos, siendo el primero la clave y el segundo el valor, asi: `espana : España` con un espacio entremedias.

Los usuarios tambien tiene custom fields, pero no se dan de alta como los anteriores, sino que se guardan y el php `adminMetaUserController` se encarga de administrarlos en el backend.

___

### Formularios con contact form 7

Para el flujo de formularios se ha usado el plugin de `contact form 7` que inicialmente es para enviar correos de contacto, pero dada su flexibilidad, es multipropósito.

Se dan de alta manualmente desde el backend y sus campos se van componiendo uno a uno. Los más interesantes son los que son tipo lista, que funcionan parecido a los custom fields, pero el separador es un pipe y el orden es el contrario `valor|clave`. En este caso no hace falta espacio entremedias.

Se ha añadido una funcionalidad nueva para hacer que los campos de contraseña se conviertan en `type="password"` y nos salgan los asteriscos. Se trata de hacer un shortcode para "suplantar" al de cf7. El shortcode llama al original, parsea el contenido y altera los inputs indicados. Se puede ver la lógica en el archivo `tools`.

También se van alterando los mensajes en las salidas de los formularios para que no ponga automáticamente el: 'se ha enviado con exito'

___

### ChromePhp: integración de logs

Se ha integrado ChromePhp para la integración de logs por consola, el funcionamiento es sencillo, se usa al estilo logger pero con los métodos estáticos `ChromePhp::log('este es mi log')` mirar doc en: https://github.com/ccampbell/chromephp

Hace falta una extesión para verlos correctamente en la consola de Chrome. Hay que tener precaución al usarlos, al ir en una cabecera de la petición, no puede contener toneladas de cosas, objetos enormes, etc. Hay que tener un poco de cuidado con lo que logamos si no queremos sobrepasar el tamaño de la cabecera.

___

### Herramienta de votaciones: Métodos básicos

Para la herramienta de votaciones se han hecho una serie de modificaciones para que pueda soportar el tipo de concurso del festival. Si bien no se ha llegado a implementar, por lo que a continuación se detallan los métodos a través de un correo con instrucciones de Lourdes:

###### VALORES GLOBALES

Los siguientes valores corresponden a la base de datos de desarrollo.

```js
	var url_api_contest = 'http://des.promociones.abc.es'
	var contestId = 97;
	var cat_i_cortos = 111;
	var cat_cortos = 112;
```

Url de la api para el resto de entornos:

* var url_api_contest = 'http://docker.promociones.abc.es'
* var url_api_contest = 'http://pre.participa.abc.es'
* var url_api_contest = 'http://participa.abc.es'

###### Datos generales concurso

Llamada a la api:

`<url_api_contest>/API/v1/concurso/json/id/<CONTEST_ID>`

```js
	$.post(url_api_contest+"/API/v1/concurso/json/id/97",function(data) {
	    ...
	});  
```

Devuelve un json del tipo:

```json
	{
		"datosgenerales": {
			"id": 97,
			"name": "FIBABC 2018 local",
			"legal": "Este es un texto legal de prueba para FIBABC",
			"state": 1,
			"entry": "Entrada de concurso de ejemplo para FIBABC 2018",
			"description": "Descripci&oacute;n de concurso de ejemplo para FIBABC 2018",
			"type": 0,
			"subtype": 4,
			"subjetive_question": "",
			"use_gigya": true,
			"use_subjetive_question": "",
			"start_date": "2017-10-24T00:00:00+0200",
			"end_date": "2018-05-01T00:00:00+0200",
			"answers_visible": 0
		},
		"participantes": "1"
	}
```

###### Insertar candidato

Parámetros a pasar en el body:

```js
	var arr_question = {
		candidateid: null,  // ID DE CANDIDATO NULO POR SER INSERCIÓN
		contestid: 97,  // ID DE CONCURSO
		categoryid: 111,  // ID DE CATEGORIA (CORTOS O I-CORTOS)
		externaluid: 'Esto es un texto con información de brightcove',
		name: 'Video de prueba',
		tags: 'suspense,intriga,thriller'
	};
```

Llamada a la api:

```js
	$.post(url_api_contest+"/API/v1/concurso/savequestion/json",JSON.stringify(arr_question),function(data) {
	    ...
	});  
```

Devuelve un json donde aparece el id del candidato creado en la bbdd de los concursos y la acción realizada (en este caso, inserción):

```json
	{
		"code": 200,
		"message": {
			"candidateId": 296,
			"action": "insert"
		}
	}
```

###### Actualizar candidato

Parámetros a pasar en el body (mismo json anterior pero en este caso se pasa el id del candidato a actualizar):

```js
	var arr_question = {
		candidateid: 292,  // ID DE CANDIDATO A ACTUALIZAR
		contestid: 97,   // ID DE CONCURSO
		categoryid: 111,   //ID DE CATEGORIA (CORTOS O I-CORTOS)
		externaluid: 'Esto es un texto con información de brightcove',  // UID EXTERNO PARA LOS VIDEOS
		name: 'Video de prueba',  // NOMBRE DEL CANDIDATO
		tags: 'suspense,intriga,thriller'  // GÉNERO DEL CORTO
	};
```

Llamada a la api:

```js
	$.post(url_api_contest+"/API/v1/concurso/savequestion/json",JSON.stringify(arr_question),function(data) {
	     ...
	});  
```

Devuelve un json donde aparece el id del candidato creado en la bbdd de los concursos y la acción realzada (en este caso, actualización):

```json
	{
		"code": 200,
		"message": {
			"candidateId": 296,
			"action": "update"
		}
	}
```

###### Login de usuario

Se llama antes de realizar una votación.

Parámetros de Gigya a pasar en el body:

```js
	var arrData = {
		name: "Lourdes10 lourdes10", 	//NOMBRE Y APELLIDO : user.firstName + ' ' + user.lastName
		nickname: "lourdes10_2953", 	//NICKNAME : user.nickname
		email: "lourdes10@yopmail.com", 	//EMAIL : user.email
		UID: "627f14779ef14787805d90026be1e80d", 	// ID DE USUARIO : user.UID
	};
```

Llamada a la api:

```js
	$.post(url_api_contest+"API/contest/login",JSON.stringify(arrData),function(data) {
		var dataUserId = data.user.id;
	});
```

Devuelve el id de la bbdd del usuario tanto si se acaba de generar como si ya existe.

###### Comprobar si se puede votar

Llamada a la api: `<url_api_contest>+"/API/contest/can-vote/<CONTEST_ID>/<GIGYA_USER_ID>`

```js
	$.post(url_api_contest+"/API/contest/can-vote/97/627f14779ef14787805d90026be1e80d",function(data) {
	     ...
	});    
```

Devuelve un json del tipo:

```json
	{
		"code": 200,
		"message": "OK"
	}
```
###### Insertar votos

Parámetros a pasar en el body:

```js
	var arr_vote = {
		"contest": 97, // ID DE CONCURSO
		"catid": 289,  // ID DE CANDIDATO A VOTAR
		"user": "88", 	// ID DE USUARIO DE BBDD DE CONCURSOS
		"token": "627f14779ef14787805d90026be1e80d",   // ID DE USUARIO DE GIGYA
		"subjetive": 0,  //PARA ESTE CONCURSO, SIEMPRE ES 0
		"wpIP": "192.168.99.100",   //IP DEL USUARIO
		"numVotos": 5  //VOTOS A GUARDAR
	};
```

Llamada a la api:

```js
	$.post(url_api_contest+"/API/contest/modelo/vote/",JSON.stringify(arr_question),function(data) {
	     ...
	});     
```

Devuelve un json del tipo:

```json
{
	"code": 200,
	"message": "Ok"
}
```

###### Ranking completo sin ordenación por concurso y categoría

Llamada a la api: `<url_api_contest>/API/v1/concurso/json/<CONTEST_ID>/<CATEGORY_ID>/candidates/ranking`

```js
	$.post(url_api_contest+"/API/v1/concurso/json/97/111/candidates/ranking",function(data) {
	     ...
	});    
```

Devuelve un json del tipo:

```json
	[
		{
			"id": 111,
			"name": "Cortos",
			"category": "",
			"options_type": 0,
			"options": [
				{
					"id": 288,
					"name": "Video de prueba 1",
					"checked": false,
					"category": "Cortos",
					"tags": "suspense,intriga,thriller",
					"externaluid": "Esto es un texto con información de brightcove 1",
					"rank": "8"
				},
				{
					"id": 289,
					"name": "Video de prueba 2",
					"checked": false,
					"category": "Cortos",
					"tags": "comedia",
					"externaluid": "Esto es un texto con información de brightcove 2",
					"rank": "0"
				}
			]
		}
	]
```

###### Ranking ordenado descendentemente con paginación por concurso y categoría

Parámetros a pasar en el body:

```js
	var arr_ranking = {
		"hits": 10,	// NUMERO DE ELEMENTOS A MOSTRAR (SI ES NULO, POR DEFECTO SERÁ 20)
		"offset": 0  // PRIMER ELEMENTO A MOSTRAR (SI ES NULO, POR DEFECTO SERÁ 0, ED. EL PRIMER ELEMENTO)
	};
```

Llamada a la api: `<url_api_contest>/API/v1/concurso/json/<CONTEST_ID>/<CATEGORY_ID>/candidates/bestranking/`

``` js
	$.post(url_api_contest+"/API/v1/concurso/json/97/111/candidates/bestranking/",JSON.stringify(arr_ranking),function(data) {
	     ...
	});   
```

Devuelve un json del tipo:

```json
	{
		"288": {
			"rank": "8",
			"id": 288,
			"name": "Video de prueba 1",
			"tags": "suspense,intriga,thriller",
			"externaluid": "Esto es un texto con información de brightcove 1"
		},
		"290": {
			"rank": "4",
			"id": 290,
			"name": "Video de prueba 2",
			"tags": "comedia",
			"externaluid": "Esto es un texto con información de brightcove 2"
		},
		"294": {
			"rank": "0",
			"id": 294,
			"name": "n_Video de prueba i",
			"tags": "n_suspense,intriga,thriller",
			"externaluid": "n_Esto es un texto con información de brightcove"
		},
		"293": {
			"rank": "0",
			"id": 293,
			"name": "Video de prueba 1",
			"tags": "suspense,intriga,thriller",
			"externaluid": "new_Esto es un texto con información de brightcove"
		}
	}
```

###### Listado completo por concurso y categoría

Llamada a la api: `<url_api_contest>/API/contest/tipo/<CONTEST_ID>/<CATEGORY_ID>/json`

```js
	$.post(url_api_contest+"/API/contest/tipo/97/111/json/",function(data) {
	     ...
	});   
```

Devuelve un json del tipo:

```json
	[
		{
			"name": "Video de prueba 1",
			"active": true,
			"options_type": 0,
			"question_order": 0,
			"tags": "suspense,intriga,thriller",
			"externaluid": "Esto es un texto con información de brightcove",
			"id": 288,
			"contest": {
				"name": "FIBABC 2017",
				"description": "Descripci&oacute;n de concurso de ejemplo para FIBABC 2017",
				"entry": "Entrada de concurso de ejemplo para FIBABC 2017",
				"start_date": "2017-10-24T00:00:00+0200",
				"end_date": "2018-05-01T00:00:00+0200",
				"winner_type": "2",
				"type": 0,
				"subtype": 4,
				"frecuency": 60,
				"frecuency_number": 6,
				"max_votes_number": 5,
				"answers_visible": 0,
				"status": 1,
				"legal": "Este es un texto legal de prueba para FIBABC",
				"usegigya": true,
				"iplimitvote": false,
				"id": 97,
				"portal": 1
			},
			"category": {
				"name": "Cortos",
				"id": 111,
				"active": true,
				"check_answers": false,
				"slider": false,
				"contest": {
					"name": "FIBABC 2017",
					"description": "Descripci&oacute;n de concurso de ejemplo para FIBABC 2017",
					"entry": "Entrada de concurso de ejemplo para FIBABC 2017",
					"start_date": "2017-10-24T00:00:00+0200",
					"end_date": "2018-05-01T00:00:00+0200",
					"winner_type": "2",
					"type": 0,
					"subtype": 4,
					"frecuency": 60,
					"frecuency_number": 6,
					"max_votes_number": 5,
					"answers_visible": 0,
					"status": 1,
					"legal": "Este es un texto legal de prueba para FIBABC",
					"usegigya": true,
					"iplimitvote": false,
					"id": 97,
					"portal": 1
				}
			}
		}
	]
```
###### Listado paginado por concurso y categoría

Parámetros a pasar en el body:

```js
	var arr_ranking = {
		"hits": 5,	// NUMERO DE ELEMENTOS A MOSTRAR (SI ES NULO, POR DEFECTO SERÁ EL TOTAL DE ELEMENTOS ENCONTRADOS)
		"offset": 0  // PRIMER ELEMENTO A MOSTRAR (SI ES NULO, POR DEFECTO SERÁ 0, ED. EL PRIMER ELEMENTO)
	};
```

Llamada a la api: `<url_api_contest>/API/contest/tipo/pages/<CONTEST_ID>/<CATEGORY_ID>/json`

```js
	$.post(url_api_contest+"/API/contest/tipo/pages/97/111/json",JSON.stringify(arr_ranking),function(data) {
	     ...
	});   
```

Devuelve un json del tipo:

```json
	[
		{
			"name": "Video de prueba 1",
			"active": true,
			"options_type": 0,
			"question_order": 0,
			"tags": "suspense,intriga,thriller",
			"externaluid": "Esto es un texto con información de brightcove",
			"id": 288,
			"contest": {
				"name": "FIBABC 2018 local",
				"description": "Descripci&oacute;n de concurso de ejemplo para FIBABC 2018",
				"entry": "Entrada de concurso de ejemplo para FIBABC 2018",
				"start_date": "2017-10-24T00:00:00+0200",
				"end_date": "2018-05-01T00:00:00+0200",
				"winner_type": "2",
				"type": 0,
				"subtype": 4,
				"frecuency": 60,
				"frecuency_number": 6,
				"max_votes_number": 5,
				"answers_visible": 0,
				"status": 1,
				"legal": "Este es un texto legal de prueba para FIBABC",
				"usegigya": true,
				"iplimitvote": false,
				"id": 97,
				"portal": 1
			},
			"category": {
				"name": "Cortos",
				"id": 111,
				"active": true,
				"check_answers": false,
				"slider": false,
				"contest": {
					"name": "FIBABC 2018 local",
					"description": "Descripci&oacute;n de concurso de ejemplo para FIBABC 2018",
					"entry": "Entrada de concurso de ejemplo para FIBABC 2018",
					"start_date": "2017-10-24T00:00:00+0200",
					"end_date": "2018-05-01T00:00:00+0200",
					"winner_type": "2",
					"type": 0,
					"subtype": 4,
					"frecuency": 60,
					"frecuency_number": 6,
					"max_votes_number": 5,
					"answers_visible": 0,
					"status": 1,
					"legal": "Este es un texto legal de prueba para FIBABC",
					"usegigya": true,
					"iplimitvote": false,
					"id": 97,
					"portal": 1
				}
			}
		},
		{
			"name": "Video de prueba 2",
			"active": true,
			"options_type": 0,
			"question_order": 0,
			"tags": "suspense,intriga,thriller",
			"externaluid": "Esto es un texto con información de brightcove",
			"id": 289,
			"contest": {
				"name": "FIBABC 2018 local",
				"description": "Descripci&oacute;n de concurso de ejemplo para FIBABC 2018",
				"entry": "Entrada de concurso de ejemplo para FIBABC 2018",
				"start_date": "2017-10-24T00:00:00+0200",
				"end_date": "2018-05-01T00:00:00+0200",
				"winner_type": "2",
				"type": 0,
				"subtype": 4,
				"frecuency": 60,
				"frecuency_number": 6,
				"max_votes_number": 5,
				"answers_visible": 0,
				"status": 1,
				"legal": "Este es un texto legal de prueba para FIBABC",
				"usegigya": true,
				"iplimitvote": false,
				"id": 97,
				"portal": 1
			},
			"category": {
				"name": "Cortos",
				"id": 111,
				"active": true,
				"check_answers": false,
				"slider": false,
				"contest": {
					"name": "FIBABC 2018 local",
					"description": "Descripci&oacute;n de concurso de ejemplo para FIBABC 2018",
					"entry": "Entrada de concurso de ejemplo para FIBABC 2018",
					"start_date": "2017-10-24T00:00:00+0200",
					"end_date": "2018-05-01T00:00:00+0200",
					"winner_type": "2",
					"type": 0,
					"subtype": 4,
					"frecuency": 60,
					"frecuency_number": 6,
					"max_votes_number": 5,
					"answers_visible": 0,
					"status": 1,
					"legal": "Este es un texto legal de prueba para FIBABC",
					"usegigya": true,
					"iplimitvote": false,
					"id": 97,
					"portal": 1
				}
			}
		}
	]
```

___

### Otras consideraciones

###### Ediciones antiguas

Para las ediciones anteriores se ha pensando en una mapeo url's a nivel de servidor web al estilo abc. Encontrar patrones antiguos y mapear los patrones para que las peticioes se dirijan al sitio correcto. Se consultó con sistemas y era factible, lo único que hay que tener en cuenta es que no haya portadas, fichas, urls que sean demasiado similares.

###### Flujo de desarrollo y subidas

El repo es compartido entre varios proyectos y se usa la rama `PREPRODUCCION` para subir, si bien como no hay mucho trafico de desarrollo, no es necesario realizar pull request sobre la rama, sino comitear direcamente en ella, siempre teniendo precaución, pueda haber cambios de otros proyectos.
