<?php
function limit_string($string, $charlimit) {
  $string = strip_tags($string, '<img>');
  if(mb_substr($string,$charlimit-1,1) != ' ')
  {
      $string = mb_substr($string,'0',$charlimit);
      $array = explode(' ',$string);
      array_pop($array);
      $new_string = implode(' ',$array);

      return $new_string.'...';
  }
  else
  {
      return mb_substr($string,'0',$charlimit-1).'...';
  }
}

global $wp;

global $wp_query;
$desc = $wp_query->post;
$desc_text = get_field('seo_description', $description->ID);

function get_first_paragraph(){
  global $post;

  $str = wpautop( get_the_content() );
  return limit_string( $str, 135 );
}
?><!DOCTYPE html>
<html <?php language_attributes(); ?> class="no-js">
<head>
	<link rel="dns-prefetch" href="//fonts.google.com/">
	<link rel="dns-prefetch" href="//code.jquery.com/">
	<link rel="dns-prefetch" href="//cdnjs.cloudflare.com/">
	<link rel="dns-prefetch" href="<?php echo get_site_url(); ?>">
	<link rel="canonical" href="<?php echo home_url( $wp->request ); ?>">
	<meta charset="<?php bloginfo( 'charset' ); ?>">

	<?php if( is_post_type_archive('receta') ): ?>
		<meta name="description" content="Descubre todas las recetas de cocina del Concurso ABC Supersanos. Vota tus platos de comida favoritos y las videorecetas saludables, ricas y divertas que más te gusten.">
		<meta name="twitter:description" content="Descubre todas las recetas de cocina del Concurso ABC Supersanos. Vota tus platos de comida favoritos y las videorecetas saludables, ricas y divertas que más te gusten.">
	<?php else : ?>
		<meta name="description" content="<?php echo empty($desc_text)?get_bloginfo('description'):$desc_text; ?>">
		<meta name="twitter:description" content="<?php echo empty($desc_text)?get_bloginfo('description'):$desc_text; ?>">
	<?php endif; ?>

	<meta name="viewport" content="width=device-width, initial-scale=1" />
	<meta name="robots" content="index,follow" />
	<link rel="profile" href="//gmpg.org/xfn/11">
	<?php if( is_post_type_archive('receta') ): ?>
		<title>Recetas sanas del <?php bloginfo('name'); ?></title>
		<meta name="title" content="Recetas sanas del  <?php bloginfo('name'); ?>">
		<meta name="twitter:title" content="Recetas sanas del  <?php bloginfo('name'); ?>">
	<?php else : ?>
		<title><?php wp_title(''); ?> <?php bloginfo('name'); ?></title>
		<meta name="title" content="<?php wp_title(''); ?> <?php bloginfo('name'); ?>">
		<meta name="twitter:title" content="<?php wp_title(''); ?> <?php bloginfo('name'); ?>">
	<?php endif; ?>
	<?php if ( is_singular() && pings_open( get_queried_object() ) ) : ?>
		<link rel="pingback" href="<?php bloginfo( 'pingback_url' ); ?>">
	<?php endif; ?>
	<!-- open graph -->
	<meta property="og:title" content="<?php wp_title(''); ?> <?php bloginfo('name'); ?>" />
    <meta property="og:description" content="<?php bloginfo('description'); ?>" />
    <meta property="og:url" content="<?php echo home_url( $wp->request ); ?>" />
    <meta property="og:image:url" content="<?php echo get_stylesheet_directory_uri(); ?>/img/cartel-ed2.jpg" />
    <!-- twitter card -->
    <meta name="twitter:card" content="summary_large_image">
	<meta name="twitter:site" content="@abc_es">
	<meta name="twitter:image:src" content="<?php echo get_stylesheet_directory_uri(); ?>/img/cartel-ed2.jpg">
	<meta name="twitter:creator" content="@abc_es">

	<link rel="stylesheet" href="<?php bloginfo('stylesheet_url'); ?>" type="text/css" media="all" />
	<script type="text/javascript">
		var baseUrl = '<?php echo get_stylesheet_directory_uri(); ?>';
		var webUrl  = '<?php echo get_site_url(); ?>';
		var adminUrl = '<?php echo admin_url('admin-ajax.php'); ?>';
		/*if ('serviceWorker' in navigator ) {
		  navigator.serviceWorker.register( webUrl + '/sw.js', {scope: webUrl+'/' });
		}*/
	</script>
	<script src="//assets.adobedtm.com/ed924dd314b24fbc7af1a00ec99aee0d3b3ef5b9/satelliteLib-12ba40949f01152135ce95bd263f72f7d5ecfddd.js"></script>
	<script src="//code.jquery.com/jquery-2.2.4.min.js"   integrity="sha256-BbhdlvQf/xTY9gja0Dq3HiwQF8LaCRTXxZKRutelT44="   crossorigin="anonymous"></script>
	<link href="//fonts.googleapis.com/css?family=Roboto|Roboto+Slab:300,400" rel="stylesheet">
	<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-cookie/1.4.1/jquery.cookie.js"></script>

	<?php wp_head(); ?>

	<!-- GIGYA v3 CARGA AUTOM�TICA Js v3 de vocento gigya
	Para cargar este fichero con el include SSI: # include virtual="/includes/include-gigya_comunes_pro.html"
	-->

	<!-- Dependencias comunes de JS - combined-->
	<!-- TODO: ELIMINAR ||| NO SE PUEDE CARGAR AQU�, SE DEBE CARGAR EN LAS P�GINAS EST�TICAS -->
	<script type="text/javascript" src="//nets.vocento.com/social-login/v3/abc/dependencias/rediseno/vocento.vocuser.combined_dependencias.js?v=201711300634"></script>


	<!-- Inicio carga con Servidor AKAMAI -->
	<!-- INICIO Carga Js v3 de vocento gigya (params + loadGigya) -->
	<script type="text/javascript" src="//nets.vocento.com/social-login/v3/abc/config/vocento.gigya.combined_loader.js?v=201711300634"></script>
	<!-- Fin carga por Servidor Akamai -->


	<script type="text/javascript">
	var jQueryVersion = $;
	var configLoadGigya = '';
	if ((typeof config === 'undefined') || (!config)) {
	configLoadGigya = new Vocento.Config(jQueryVersion, Vocento.Params.Config, document.URL, false); /* �ltimo par�metro siempre debug a false en pro */
	} else {
	configLoadGigya = config;
	}
	if ((typeof customService === 'undefined') || (!customService)) {
	var customService = '';
	}
	var loadGigya = new Vocento.LoadGigya(jQueryVersion, configLoadGigya, Vocento.Params.LoadGigya, customService);
	loadGigya.init();
	</script>
	<!-- FIN Carga Js v3 de vocento gigya -->
	<!-- GIGYA v3 - Carga desde el servidor de ABC. ABC no tiene ESI, no podemos cargar desde otro servidor debido a crossdomain -->




<script>
        /**
         *  Para usuario ya REGISTRADO Y LOGUEADO en el sitio actual.
         **/
		function comprobarUsuarioVotacion() {
				jQuery('body').removeClass('js-unlogged-gigya');
			}

        jQuery(document).one('vocento.gigya.accounts.onDataReady', 'body', function(e) {
            var authenticated = false;
            var gigyaEvent = e.gigya_event;
            profile = gigyaEvent.profile;
            data = gigyaEvent.data;

            if (0 == gigyaEvent.errorCode) {
                authenticated = (gigyaEvent.UID && gigyaEvent.UID != '');
            }
            if (authenticated) {
                userProfile = profile;
                userData = data;
            }

            gigya.socialize.getUserInfo({ callback: comprobarUsuarioVotacion });
        });


	</script>
	<!-- AÑADIR ANALÍTICA, COMSCORE Y TAGMANAGER -->
	<script type="text/javascript">
		var OAS_sitepage = 'concurso//supersanos';
		var noticiaid = '';
		var seccionid = 'Familia';
		var objectPublishId = 'familia';
		var objectMetricsId = 'familia';
		var objectTopics = '';
		var objectAuthors = '';
		var voc_site = 'abc-es';
		var voc_ed = 'nacional';
		var voc_ate = 'familia';
		var voc_se = 'familia';
		var voc_s1 = 'supersanos';
		var voc_s2 = 'concurso';
        <?php
        global $post;
        $s3 = '';
        $voc_tn = 'portadilla';
        $voc_tc = 'portadilla';
        $slug = $post->post_ID;
        if($id == 23) {
            $s3 = 'inscripcion';
        }elseif($slug == 74){
            $s3 = 'bases';
        /*}elseif($slug == 'politica-de-privacidad'){
            $s3 = 'privacidad';
        }elseif($slug == 'votar' || $slug == 'candidatos' || $slug == 'votar' || $slug == 'comparador' || $slug == 'contacto' || $slug == 'bases' || $slug == 'jurado'){
            $s3 = $slug;*/
        }else {
            $s3 = 'concurso';
            $voc_tn = $post->post_name;
            $voc_tc = 'portadilla';
        }
        ?>
        var voc_s3 = '<?php echo $s3; ?>';
		var voc_s4 = '';
		var voc_tc = '<?php echo $voc_tc; ?>';
        var voc_tcnew = '<?php echo $voc_tc; ?>';
		var voc_or = '';
		var voc_pl = 'm-responsive';
        var voc_tn = '<?php echo $voc_tn; ?>';
		var tgm_website = 'ABC';
		var tgm_mobilesite = 'ABC -m';
		var tgm_section = 'familia';
		var tgm_subsection = 'supersanos';
		var tgm_channel = '';
		var tgm_type = "noticia";

		var voc_fep = '<?php echo get_the_time("YmdHis"); ?>';
		var voc_fem = '<?php echo get_the_modified_time("YmdHis"); ?>';
		var voc_au = '';
		var voc_pr = 1;
		var dataLayer = [{
		    'Site': 'abc-es',
		    'Seccion': 'familia',
		    'Subseccion': 'supersanos',
		    'Canal': 'concurso',
		    'Blog': '',
		    'Servicio': 'familia',
		    'Sub-Servicio': '' //, 'Tipo': 'portada'
		}];
		var id_imagen = '';
		var id_video = '';
	</script>
	<script type="text/javascript">
		window.onload = function() {
		window.vocento = window.vocento || {};
		window.vocento.dtm = window.vocento.dtm || {};
		window.vocento.dtm.data = {
			ns_site : "abc-es",
			voc_site : "abc-es",
			voc_se : "familia",
			voc_s1 : "supersanos",
			voc_s2 : "concurso",
			voc_ed : "nacional",
			voc_pr : 1,
			voc_pl : "",
			voc_ate: "familia",
			voc_tc : "portadilla",
			<?php if ( get_the_ID() == 23 ): $voc_s3 = 'inscripcion'; //Inscripción ?>
				voc_tcnew : "portadilla",
				voc_tn : "portadilla",
				name   : "familia.supersanos.concurso.inscripcion.portadilla",
				voc_s3 : "inscripcion"
			<?php elseif( get_the_ID() == 74 ): $voc_s3 = 'bases'; ?>
				voc_tcnew : "portadilla",
				voc_tn : "portadilla",
				name   : "familia.supersanos.concurso.bases.portadilla",
				voc_s3 : "bases"
			<?php elseif( is_post_type_archive('receta') ): $voc_s3 = 'videorecetas'; ?>
				voc_tcnew : "portadilla",
				voc_tn : "portadilla",
				name   : "familia.supersanos.concurso.videorecetas.portadilla",
				voc_s3 : "videorecetas"
			<?php elseif( is_singular('receta') ): $voc_s3 = 'videorecetas'; ?>
				voc_tcnew : "noticia.video",
				voc_tn : "<?php the_title(); ?>",
				name   : "familia.supersanos.concurso.videorecetas.[<?php the_title(); ?>]",
				voc_s3 : "videorecetas"
			<?php else : $voc_s3 = 'concurso'; ?>
				voc_tcnew : "portadilla",
				voc_tn : "portadilla",
				name   : "familia.supersanos.concurso.presentacion.portadilla",
				voc_s3 : "concurso"
			<?php endif; ?>
			}
		_satellite.track('view');
		};
	</script>
	<!-- ANALÍTICA -->
	<script type="text/javascript">
		var _sf_async_config={};_sf_async_config.uid = 14289;_sf_async_config.domain = 'pren.abc.es';var mSect =  ""+((voc_s4 !== "") ? voc_s4 + "," : "")+ ((voc_s3 !== "") ? voc_s3 + "," : "")+ ((voc_s2 !== "") ? voc_s2 + "," : "")+ ((voc_s1 !== "") ? voc_s1 + "," : "")+voc_se;voc_se;_sf_async_config.sections = mSect;_sf_async_config.authors = ''+voc_au;(function(){function loadChartbeat() {window._sf_endpt=(new Date()).getTime();var e = document.createElement('script');e.setAttribute('language', 'javascript');e.setAttribute('type', 'text/javascript');e.setAttribute('src',(('https:' == document.location.protocol) ? 'https://a248.e.akamai.net/chartbeat.download.akamai.com/102508/' : '//static.chartbeat.com/') + 'js/chartbeat.js');document.body.appendChild(e);}var oldonload = window.onload;window.onload = (typeof window.onload != 'function') ? loadChartbeat : function() { oldonload(); loadChartbeat(); };})();
	</script>

	<!-- COMSCORE -->
	<script type="text/javascript">
		// <![CDATA[
		voc_site= 'abc-es';ns_site = 'abc-es';if(typeof voc_pr=='undefined') {voc_pr = 1;};
		if((document.location.href.indexOf('abcdesevilla')!=-1)||(document.location.href.indexOf('sevilla.abc')!=-1)||(document.location.href.indexOf('sevilla-origin.abc')!=-1)||(document.location.href.indexOf('abcsevilla')!=-1)){ns_site = 'abcdesevilla-es';voc_site= 'abcdesevilla-es';}else{ns_site = 'abc-es';voc_site= 'abc-es';};if(window.location.href.indexOf("lavozdigital.es") > -1 ) { ns_site = 'lavozdigital';voc_site= 'lavozdigital';};
		var lDcs = [{b:"a",l:/[\u00e1\u00e0\u00e2\u00e3\u00e4]/g},{b:"e",l:/[\u00e9\u00e8\u00ea\u00eb]/g},{b:"i",l:/[\u00ed\u00ec\u00ee\u00ef]/g},{b:"o",l:/[\u00f3\u00f2\u00f4\u00f5\u00f6]/g},{b:"u",l:/[\u00fa\u00f9\u00fb\u00fc]/g},{b:"n",l:/[\u00f1]/g},{b:"c",l:/[\u00e7]/g},{b:"-",l:/[\. \-]+/g},{b:"_",l:/[|/_]+/g},{b:"",l:/[^a-z_0-9-]+/g},{b:"-",l:/[\-]+/g},{b:"_",l:/[\-]*_[\-]*/g}];function normat(t) { str=t;str=str.toLowerCase();for(var i=0; i<lDcs.length; i++) {str = str.replace(lDcs[i].l, lDcs[i].b);};return str;};if (typeof voc_se  == 'undefined'){urlcorte=window.location.href.split("/");voc_tc = 'otros';voc_tcnew = 'otros';try{voc_se=urlcorte[3];if(urlcorte[3].indexOf(".htm") > -1){voc_se='';};if(urlcorte[3].indexOf(".php") > -1){voc_se='';};if(urlcorte[3].indexOf(".asp") > -1){voc_se='';};if(urlcorte[3].indexOf(".php") > -1){voc_se='';};} catch(err) {};try{voc_s1=urlcorte[4];if(urlcorte[4].indexOf(".htm") > -1){voc_s1='';};if(urlcorte[4].indexOf(".php") > -1){voc_s1='';};if(urlcorte[4].indexOf(".asp") > -1){voc_s1='';};if(urlcorte[4].indexOf(".php") > -1){voc_s1='';};} catch(err) {};try{voc_s2=urlcorte[5];if(urlcorte[5].indexOf(".htm") > -1){voc_s2='';};if(urlcorte[5].indexOf(".php") > -1){voc_s2='';};if(urlcorte[5].indexOf(".asp") > -1){voc_s2='';};if(urlcorte[5].indexOf(".php") > -1){voc_s2='';};} catch(err) {};try{voc_s3=urlcorte[6];if(urlcorte[6].indexOf(".htm") > -1){voc_s3='';};if(urlcorte[6].indexOf(".php") > -1){voc_s3='';};if(urlcorte[6].indexOf(".asp") > -1){voc_s3='';};if(urlcorte[6].indexOf(".php") > -1){voc_s3='';};} catch(err) {};voc_pr = 1;voc_pu ='';};var ns_site=voc_site||"";var voc_site=voc_site||"";var voc_se=voc_se||"";var voc_s1=voc_s1||"";var voc_s2=voc_s2||"";var voc_s3=voc_s3||"";var voc_s4=voc_s4||"";var voc_tn=voc_tn||"";var voc_tc=voc_tc||"";var voc_tcnew=voc_tcnew||"";var voc_ed=voc_ed||"";var voc_au=voc_au||"";var voc_or=voc_or||"";var voc_pr=voc_pr||"";var voc_au=voc_au||"";var voc_fep=voc_fep||"";var voc_fem=voc_fem||"";var voc_pl=voc_pl||"";var voc_pu=voc_pu||"";var voc_ate=voc_ate||"";var voc_adp=voc_adp||"";var voc_adb=voc_adb||"";var voc_idi=voc_idi||"";tgm_website = "ABC";var voc_ho=0;voc_usrag=voc_usrag||"";voc_usrgen=voc_usrgen||"";voc_usrcp=voc_usrcp||"";voc_tusr=voc_tusr||"anonimo"; (document.referrer==('//'+document.domain+'/') || document.referrer==('//'+document.domain+'/index.asp') || document.referrer==('//'+document.domain+'/index.php') ||document.referrer==('//'+document.domain+'/index.html')) ? voc_ho = 1 : voc_ho = 0;var ns_http_status=ns_http_status||"";var voc_s4=normat(voc_s4);var voc_name=(voc_se!=''?voc_se+'.':'')+(voc_s1!=''?voc_s1+'.':'')+(voc_s2!=''?voc_s2+'.':'')+(voc_s3!=''?voc_s3+'.':'')+(voc_s4!=''?voc_s4+'.':'')+voc_tn;var voc_pw_pid = '';var voc_pw_meter = '';var voc_pw_count = '';var voc_pw_max = '';var voc_pw_result = '';var voc_pw_cookie = '';var voc_usrid="";var voc_usrser="";var voc_usrsvs="";try {if(typeof vocUserGetData=='function'){voc_usrid=vocUserGetData('uid')||"";voc_usrid=voc_usrid||'';voc_usrid=voc_usrid.replace(/=/g,".");};var voc_tusr=""; (typeof getUserType=='function')?voc_tusr=getUserType():voc_tusr="anonimo";voc_tusr=voc_tusr||"";var voc_usrcp=""; (typeof vocUserGetData=='function')?voc_usrcp=vocUserGetData('zip'):voc_usrcp="";voc_usrcp=voc_usrcp||"";var voc_usrgen=""; (typeof vocUserGetData=='function')?voc_usrgen=vocUserGetData('gender'):voc_usrgen="";voc_usrgen=voc_usrgen||"";var voc_usrag=""; (typeof vocUserGetData=='function')?voc_usrag=vocUserGetData('age'):voc_usrag="";voc_usrag=voc_usrag||"";} catch(err) {};var voc_adb=0; if(typeof checkAdBlock=='undefined') {voc_adb=1;};
		if(typeof window.Krux=='undefined'){voc_krux=0;};var lineaurl="";var outbraind=1;if(document.location.href.indexOf("/20")>-1){lineaurl = window.location.href;lineaurl =lineaurl.replace("www-origin", "www");lineaurl =lineaurl.replace("www.abc.es", "www.abc.es"); lineaurl =lineaurl.replace("sevilla.abc.es", "sevilla.abc.es");lineaurl =lineaurl.replace("sevilla-origin.abc.es", "sevilla.abc.es");lineaurl =lineaurl.replace("www.abcdesevilla.es", "sevilla.abc.es"); }
		// ]]>
	</script>
	<script type="text/javascript">
		// <![CDATA[
		function udm_(e){var t="comScore=",n=document,r=n.cookie,i="",s="indexOf",o="substring",u="length",a=2048,f,l="&ns_",c="&",h,p,d,v,m=window,g=m.encodeURIComponent||escape;if(r[s](t)+1)for(d=0,p=r.split(";"),v=p[u];d<v;d++)h=p[d][s](t),h+1&&(i=c+unescape(p[d][o](h+t[u])));e+=l+"_t="+ +(new Date)+l+"c="+(n.characterSet||n.defaultCharset||"")+"&c8="+g(n.title)+i+"&c7="+g(n.URL)+"&c9="+g(n.referrer),e[u]>a&&e[s](c)>0&&(f=e[o](0,a-8).lastIndexOf(c),e=(e[o](0,f)+l+"cut="+g(e[o](f+1)))[o](0,a)),n.images?(h=new Image,m.ns_p||(ns_p=h),h.src=e):n.write("<","p","><",'img src="',e,'" height="1" width="1" alt="*"',"><","/p",">")};udm_('http'+(document.location.href.charAt(4)=='s'?'s://sb':'://b')+'.scorecardresearch.com/b?c1=2&c2=7715761&ns_site='+ns_site+'&voc_site='+voc_site+'&name='+voc_name+'&voc_se='+voc_se+'&voc_s1='+voc_s1+'&voc_s2='+voc_s2+'&voc_s3='+voc_s3+'&voc_s4='+voc_s4+'&voc_tn='+voc_tn+'&voc_ho='+voc_ho+'&voc_tc='+voc_tc+'&voc_tcnew='+voc_tcnew+'&voc_ed='+voc_ed+'&voc_au='+voc_au+'&voc_fep='+voc_fep+'&voc_fem='+voc_fem+'&voc_or='+voc_or+'&voc_pr='+voc_pr+'&voc_pl='+voc_pl+'&voc_pu='+voc_pu+'&voc_usrid='+voc_usrid+'&voc_tusr='+voc_tusr+'&voc_usrcp='+voc_usrcp+'&voc_usrgen='+voc_usrgen+'&voc_usrag='+voc_usrag+'&voc_ate='+voc_ate+'&voc_adb='+voc_adb+''+'&voc_krux='+voc_krux+'');
		function ns_onclick(q,f,u,b,o){var i=window,l=i.ns_p,m=l&&l.src,s="&ns_",h=document.referrer.replace(/\/$/,""),f=f||q.href,o=o||"",j={t:0,o:0},e=eventURL=c1_match=c2_match="",c=/\bc1=[^&]+\b/i,g=/\bc2=[^&]+\b/i,p=(i.encodeURIComponent?encodeURIComponent:escape),n="3.1212.07";if(m&&(c1_match=l.src.match(c))&&!c.test(u)){e+="&"+c1_match}if(m&&(c2_match=l.src.match(g))&&!g.test(u)){e+="&"+c2_match}if(m){var t=l.src,k=t.indexOf("?");eventURL=t.substr(0,k>-1?k:t.length)+"?"}eventURL=[eventURL,u,e,s,"type=",b,s,"action=view",s,"_t=",+new Date,h?s+"referrer="+p(h):"",s,"sc_sv=",n,s,"sc_href=",p(f).substr(0,1000)].join("");var r=q&&q.target?q.target.replace(/^_/,""):"self",d=new Image();if(i[r]){j.t=(function(w,v,a){return function(){clearTimeout(a.o);d.onload=d.onerror=function(){return};i[w].location.href=v}})(r,f,j);j.o=setTimeout(j.t,5000);d.onload=d.onerror=j.t}else{i.open(f,r,o)}d.src=eventURL;return false};
		// ]]>
	</script>
	<noscript>
		<p><img src="//sb.scorecardresearch.com/p?c1=2&c2=7715761&cv=2.0&cj=1&ns_site=abc-es&voc_site=abc-es&amp;voc_se=&amp;voc_s1=&amp;voc_s2=&amp;voc_s3=&amp;voc_s4=&amp;voc_tn=&amp;voc_ho=&amp;voc_tc=&amp;voc_tcnew=&amp;voc_ed=&amp;voc_au=&amp;voc_fep=&amp;voc_fem=&amp;voc_or=&amp;voc_pr=&amp;voc_pl=&amp;voc_pu=&amp;voc_usrid=&amp;voc_tusr=&amp;voc_ate=&amp;voc_usrag=&amp;voc_usrcp=&amp;voc_usrgen=&amp;" /></p>
	</noscript>
	<div id="estadisticas"></div>
	<script>
		//if (voc_tc=="noticia"){Kruxinit = {'site': dataLayer[0].Site,'section': dataLayer[0].Seccion,'subsection': dataLayer[0].Subseccion,'type' : dataLayer[0].Tipo};}else{Kruxinit = {'site': tgm_website,'section': tgm_section,'subsection': tgm_subsection,'type' : tgm_type};};DigitalContext.init(Kruxinit);var context = DigitalContext.getContext();
	</script>

	<!-- ADOBE ANALYTICS ABC -->
			<script src="//static.vocstatic.com/voonto2/latest/voonto.js " data-cmp="true" data-gdpr-migrate="squido-cookie-message"></script>
			<script src="//static.vocstatic.com/tag-manager/latest/vtm.js" data-property-id="12ba40949f01152135ce95bd263f72f7d5ecfddd"></script>
			<script>TagManager.ready.then(function() {TagManager.set({}).track();});</script>
			<!-- FIN ADOBE ANALYTICS -->
	<noscript><img src="https://vocento.d3.omtrdc.net/b/ss/vocabces,voces/1/G.4--NS/1111111?pageName=&g= " width="1" height="1" border="0" /></noscript>

	<!-- TAGMANAGER -->
	<script>
		(function(w,d,s,l,i){w[l]=w[l]||[];w[l].push({'gtm.start':new Date().getTime(),event:'gtm.js'});var f=d.getElementsByTagName(s)[0],j=d.createElement(s),dl=l!='dataLayer'?'&l='+l:'';j.async=true;j.src='//www.googletagmanager.com/gtm.js?id='+i+dl;f.parentNode.insertBefore(j,f);})(window,document,'script','dataLayer','GTM-TMXBMF');
	</script>
	<!-- FIN AÑADIR ANALÍTICA, COMSCORE Y TAGMANAGER -->
</head>
<body <?php body_class('js-unlogged-gigya'); ?>>
	<?php get_template_part('parts/components/header'); ?>