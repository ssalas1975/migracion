<!DOCTYPE html>
<html <?php language_attributes(); ?> class="no-js">
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<link rel="profile" href="http://gmpg.org/xfn/11">
	<title><?php wp_title('&raquo;','true','right'); ?></title>
	<?php if ( is_singular() && pings_open( get_queried_object() ) ) : ?>
	<link rel="pingback" href="<?php bloginfo( 'pingback_url' ); ?>">
	<?php endif; ?>
	<link href="//fonts.googleapis.com/css?family=Open+Sans+Condensed:300,700|Ubuntu:400,700" rel="stylesheet">
	<link rel="stylesheet" href="<?php bloginfo('stylesheet_url'); ?>" type="text/css" media="all" />
	<?php wp_head(); ?>
	<script src="//code.jquery.com/jquery-2.2.4.min.js"   integrity="sha256-BbhdlvQf/xTY9gja0Dq3HiwQF8LaCRTXxZKRutelT44="   crossorigin="anonymous"></script>
	<script src="//cdn.rawgit.com/noelboss/featherlight/1.5.0/release/featherlight.min.js" type="text/javascript" charset="utf-8"></script>
	<link href="//cdn.rawgit.com/noelboss/featherlight/1.5.0/release/featherlight.min.css" type="text/css" rel="stylesheet" />
	<script src="<?php echo get_stylesheet_directory_uri(); ?>/js/owl.carousel.js"></script>
	<script src="<?php echo get_stylesheet_directory_uri(); ?>/js/parallax.min.js"></script>
	<script src="<?php echo get_stylesheet_directory_uri(); ?>/js/spritespin.min.js"></script>
	<script src="<?php echo get_stylesheet_directory_uri(); ?>/js/main.js"></script>

	<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-cookie/1.4.1/jquery.cookie.js"></script>
	<script src="//nets.vocento.com/social-login/v2/abc/dependencias/rediseno/vocento.gigya.combined_dependencias.js?v=201603031627"></script>
	<script src="//nets.vocento.com/social-login/v2/abc/config/vocento.gigya.combined_loader.js?v=201603031627"></script>

	<script language="javascript" type="text/javascript" src="/comun/2015/js/lazyload-min.js"></script>
	<script type="text/javascript" src="https://nets.vocento.com/media/v2/js/vocento.mediaConfig.js?site=abc&version=201508250845"></script>
	<script type="text/javascript" src="https://nets.vocento.com/media/v2/js/vocento.mediaUtils.js?site=abc&version=201508250845"></script>
	<script type="text/javascript" src="https://nets.vocento.com/media/v2/js/vocento.mediaVideo.js?site=abc&version=201508250845"></script>
	<script type="text/javascript" src="https://nets.vocento.com/media/v2/js/vocento.mediaOldFunctions.js?site=abc&version=201508250845"></script>
	<script>
        var mediaUtils = new Vocento.MediaUtils(jQuery, Vocento.MediaConfig, document.URL, false);
        var mediaVideo = new Vocento.MediaVideo(jQuery, Vocento.MediaConfig, mediaUtils, document.URL);
	</script>
	<!-- disabled video plugins-->
	<script>
		pluginsVideoEnabled =  {
			"embedcodes": false
			,"socialshare": false
			,"relatedvideos": false
			,"endscreencountdown": false
		};
	</script>

	<script type="text/javascript">
		var OAS_sitepage = 'motor//premiocoche';
		var noticiaid = '';
		var seccionid = 'Motor';
		var objectPublishId = 'motor';
		var objectMetricsId = 'motor';
		var objectTopics = '';
		var objectAuthors = '';
		var voc_site = 'abc-es';
		var voc_ed = 'nacional';
		var voc_ate = 'conocer';
		var voc_se = 'motor';
		var voc_s1 = 'coche-ano';
		var voc_s2 = 'microsite';
		var voc_s3 = '';
		var voc_s4 = '';
		var voc_tc = 'noticia';
		var voc_or = 'RL';
		var voc_tn = 'portadilla';
		var voc_tc = 'portada';
		var voc_pl = 'm-responsive';

		var tgm_website = 'ABC';
		var tgm_mobilesite = 'ABC -m';
		var tgm_section = 'Conocer';
		var tgm_subsection = 'Motor';
		var tgm_channel = '';
		var tgm_type = "noticia";

		var voc_fep = '<?php echo get_the_time("YmdHis"); ?>';
		var voc_fem = '<?php echo get_the_modified_time("YmdHis"); ?>';
		var voc_au = '';
		var voc_pr = 1;
		var dataLayer = [{
		    'Site': 'abc-es',
		    'Seccion': 'motor',
		    'Subseccion': 'coche-ano',
		    'Canal': 'microsite',
		    'Blog': '',
		    'Servicio': 'conocer',
		    'Sub-Servicio': '',
		    'Tipo': 'portada'
		}];
		var id_imagen = '';
		var id_video = '';
	</script>

	<!-- [@@BEGIN ADS@@] -->
	<script type="text/javascript" src="http://www.abc.es/2015/js/publicidad.ads2015-min.js?v=27"></script>
	<!-- BEGIN Krux Control Tag for "ABC" --><!-- Source: /controltag?confid=qsba75l5v&site=ABC&edit=1 -->
	<script class="kxct" data-id="qsba75l5v" data-timing="async" data-version="1.9" type="text/javascript">
	window.Krux||((Krux=function(){Krux.q.push(arguments)}).q=[]);
	(function(){
	var k=document.createElement('script');k.type='text/javascript';k.async=true;
	var m,src=(m=location.href.match(/\bkxsrc=([^&]+)/))&&decodeURIComponent(m[1]);
	k.src = /^https?:\/\/([^\/]+\.)?krxd\.net(:\d{1,5})?\//i.test(src) ? src : src === "disable" ? "" :(location.protocol==="https:"?"https:":"http:")+"//cdn.krxd.net/controltag?confid=qsba75l5v";
	var s=document.getElementsByTagName('script')[0];s.parentNode.insertBefore(k,s);
	}());</script><!-- END Krux Controltag -->
	<script class="kxint" data-namespace="vocento" type="text/javascript">
	window.Krux||((Krux=function(){Krux.q.push(arguments);}).q=[]);
	(function(){
	var Krux = this.Krux.vocento = this.Krux.vocento || {};
	function retrieve(n){
	var m, k='kxvocento_'+n;
	if (window.localStorage) {return window.localStorage[k] || "";} else if (navigator.cookieEnabled) {m = document.cookie.match(k+'=([^;]*)');return (m && unescape(m[1])) || "";} else {return '';}}
	Krux.user = retrieve('user');Krux.segments = retrieve('segs') ? retrieve('segs').split(',') : [];var dfpp = [];
	if (Krux.user) {dfpp.push('khost=' + encodeURIComponent(location.hostname));dfpp.push('kuid=' + Krux.user);}
	for (var i = 0; i < Krux.segments.length; i++ ) {dfpp.push('ksg=' + Krux.segments[i]);}
	Krux.dfppKeyValues = dfpp.length ? dfpp.join(';') + ';' : '';
	})();var voc_krux=Krux.vocento.user;
	</script>
	<script async="async" src="https://www.googletagservices.com/tag/js/gpt.js"></script>
	<script type='text/javascript'>
	var googletag = googletag || {};googletag.cmd = googletag.cmd || [];
	/*(function() {var gads = document.createElement('script');gads.async = true; gads.type = 'text/javascript';var useSSL = 'https:' == document.location.protocol;gads.src = (useSSL ? 'https:' : 'http:') + '//www.googletagservices.com/tag/js/gpt.js';var node = document.getElementsByTagName('script')[0];node.parentNode.insertBefore(gads, node);})();*/
	googletag.cmd.push(function() {googletag.pubads().collapseEmptyDivs(true);googletag.pubads().setTargeting('ksg', Krux.vocento.segments);googletag.pubads().setTargeting('kuid', Krux.vocento.user);googletag.enableServices();});
	</script>
	<!-- [@@END ADS@@] -->
	<script>
		var ads = new Vocento.Ads(jQuery, {});
		OAS_sitepage_dc= getOasGoogle();
		googletag.cmd.push(function() {
			googletag.defineOutOfPageSlot(OAS_sitepage_dc, 'layer_inpage-id').setTargeting('pos',"layer_inpage").addService(googletag.pubads());
			googletag.defineOutOfPageSlot(OAS_sitepage_dc, 'layer_inter-id').setTargeting('pos',"layer_inter").addService(googletag.pubads());
			googletag.defineOutOfPageSlot(OAS_sitepage_dc, 'backcss-id').setTargeting('pos',"backcss").addService(googletag.pubads());
			googletag.defineOutOfPageSlot(OAS_sitepage_dc, 'publi_abc-id').setTargeting('pos',"publi_abc").addService(googletag.pubads());
			googletag.defineOutOfPageSlot(OAS_sitepage_dc, 'patrocinio1-id').setTargeting('pos',"patrocinio1").addService(googletag.pubads());
			googletag.defineOutOfPageSlot(OAS_sitepage_dc, 'patrocinio2-id').setTargeting('pos',"patrocinio2").addService(googletag.pubads());
			googletag.defineSlot(OAS_sitepage_dc, ads.getSizesGoogle('megabanner_portada'), 'megabanner_portada-id').setTargeting('pos','megabanner_portada').addService(googletag.pubads());
			googletag.defineSlot(OAS_sitepage_dc, ads.getSizesGoogle('megabanner'), 'megabanner-id').setTargeting('pos','megabanner').addService(googletag.pubads());
			googletag.defineSlot(OAS_sitepage_dc, ads.getSizesGoogle('robapaginas_portada'), 'robapaginas_portada-id').setTargeting('pos','robapaginas_portada').addService(googletag.pubads());
			googletag.defineSlot(OAS_sitepage_dc, ads.getSizesGoogle('robapaginas'), 'robapaginas-id').setTargeting('pos','robapaginas').addService(googletag.pubads())
			googletag.defineSlot(OAS_sitepage_dc, ads.getSizesGoogle('skyscraper_der'), 'skyscraper_der-id').setTargeting('pos','skyscraper_der').addService(googletag.pubads());
			googletag.defineSlot(OAS_sitepage_dc, ads.getSizesGoogle('skyscraper_izq'), 'skyscraper_izq-id').setTargeting('pos','skyscraper_izq').addService(googletag.pubads());
		});
	</script>
	<script>
		var config = new Vocento.Config(jQuery, Vocento.Params.Config, document.URL, false); /* último parámetro siempre debug a false en pro */
		if (typeof executeAfterConfig == 'function') {
		    config.log('Config => Llamando a función executeAfterConfig ...');
		    executeAfterConfig();
		}

		var jQueryVersion = jQuery;
		var customService = 'CONCURSO_Mejorcoche_2016';
		var loadGigya = new Vocento.LoadGigya(jQueryVersion, config, Vocento.Params.LoadGigya, customService);
		loadGigya.init();


		/**
		 *  Para usuario ya REGISTRADO Y LOGUEADO en el sitio actual.
		 **/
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

		jQuery(document).ready(function() {
			concursoID = jQuery("#idConcurso").val();
		    candidatoID = jQuery("#idPosicion").val();

		    /*jQuery("#btn-votar-detail").one("click",function() {
		        votarCoche();
		    });*/

		    jQuery(".ico-instagram").hide();

		    jQuery(".ico-facebook").click(function() {
		        window.open("http://www.facebook.com/sharer/sharer.php?u=<?php echo urlencode(get_permalink($post->ID)); ?>&t=<?php echo urlencode(get_the_title($post->ID)); ?>", "", "toolbar=0, status=0, width=900, height=500");
		    });
		    jQuery(".ico-twitter").click(function() {
		        window.open("https://twitter.com/intent/tweet?text=<?php echo urlencode(get_the_title($post->ID)); ?>&url=<?php echo urlencode(get_permalink($post->ID)); ?>&via=abc_es", "", "toolbar=0, status=0, width=650, height=360");
		    });
		    jQuery(".ico-pinterest").click(function() {
		        window.open('http://pinterest.com/pin/create/button/?url=<?php echo urlencode(get_permalink($post->ID)); ?>&media=<?php $pin_imagen = wp_get_attachment_image_src(get_post_thumbnail_id($post->ID), 'large'); echo $pin_imagen[0]; ?>&description=<?php echo urlencode(get_the_title($post->ID)); ?>', 'pinterest', 'toolbar=no,width=700,height=300');
		    });
		});
	</script>

	<!-- ADOBE ANALYTICS ABC -->
			<script src="//static.vocstatic.com/voonto2/latest/voonto.js " data-cmp="true"></script>
			<script src="//static.vocstatic.com/tag-manager/latest/vtm.js" data-property-id="12ba40949f01152135ce95bd263f72f7d5ecfddd"></script>
			<script>TagManager.ready.then(function() {TagManager.set({}).track();});</script>
			<!-- FIN ADOBE ANALYTICS -->
</head>

<body <?php body_class(); ?>>
	<!-- AÑADIR ANALÍTICA, COMSCORE Y TAGMANAGER -->
	<!-- ANALÍTICA -->
	<script type="text/javascript">
		var _sf_async_config={};_sf_async_config.uid = 14289;_sf_async_config.domain = 'pren.abc.es';var mSect =  ""+((voc_s4 !== "") ? voc_s4 + "," : "")+ ((voc_s3 !== "") ? voc_s3 + "," : "")+ ((voc_s2 !== "") ? voc_s2 + "," : "")+ ((voc_s1 !== "") ? voc_s1 + "," : "")+voc_se;voc_se;_sf_async_config.sections = mSect;_sf_async_config.authors = ''+voc_au;(function(){function loadChartbeat() {window._sf_endpt=(new Date()).getTime();var e = document.createElement('script');e.setAttribute('language', 'javascript');e.setAttribute('type', 'text/javascript');e.setAttribute('src',(('https:' == document.location.protocol) ? 'https://a248.e.akamai.net/chartbeat.download.akamai.com/102508/' : 'http://static.chartbeat.com/') + 'js/chartbeat.js');document.body.appendChild(e);}var oldonload = window.onload;window.onload = (typeof window.onload != 'function') ? loadChartbeat : function() { oldonload(); loadChartbeat(); };})();
	</script>

	<!-- COMSCORE -->
	<script type="text/javascript">
		// <![CDATA[
		voc_site= 'abc-es';ns_site = 'abc-es';if(typeof voc_pr=='undefined') {voc_pr = 1;};
		if((document.location.href.indexOf('abcdesevilla')!=-1)||(document.location.href.indexOf('sevilla.abc')!=-1)||(document.location.href.indexOf('sevilla-origin.abc')!=-1)||(document.location.href.indexOf('abcsevilla')!=-1)){ns_site = 'abcdesevilla-es';voc_site= 'abcdesevilla-es';}else{ns_site = 'abc-es';voc_site= 'abc-es';};if(window.location.href.indexOf("lavozdigital.es") > -1 ) { ns_site = 'lavozdigital';voc_site= 'lavozdigital';};
		var lDcs = [{b:"a",l:/[\u00e1\u00e0\u00e2\u00e3\u00e4]/g},{b:"e",l:/[\u00e9\u00e8\u00ea\u00eb]/g},{b:"i",l:/[\u00ed\u00ec\u00ee\u00ef]/g},{b:"o",l:/[\u00f3\u00f2\u00f4\u00f5\u00f6]/g},{b:"u",l:/[\u00fa\u00f9\u00fb\u00fc]/g},{b:"n",l:/[\u00f1]/g},{b:"c",l:/[\u00e7]/g},{b:"-",l:/[\. \-]+/g},{b:"_",l:/[|/_]+/g},{b:"",l:/[^a-z_0-9-]+/g},{b:"-",l:/[\-]+/g},{b:"_",l:/[\-]*_[\-]*/g}];function normat(t) { str=t;str=str.toLowerCase();for(var i=0; i<lDcs.length; i++) {str = str.replace(lDcs[i].l, lDcs[i].b);};return str;};if (typeof voc_se  == 'undefined'){urlcorte=window.location.href.split("/");voc_tc = 'otros';try{voc_se=urlcorte[3];if(urlcorte[3].indexOf(".htm") > -1){voc_se='';};if(urlcorte[3].indexOf(".php") > -1){voc_se='';};if(urlcorte[3].indexOf(".asp") > -1){voc_se='';};if(urlcorte[3].indexOf(".php") > -1){voc_se='';};} catch(err) {};try{voc_s1=urlcorte[4];if(urlcorte[4].indexOf(".htm") > -1){voc_s1='';};if(urlcorte[4].indexOf(".php") > -1){voc_s1='';};if(urlcorte[4].indexOf(".asp") > -1){voc_s1='';};if(urlcorte[4].indexOf(".php") > -1){voc_s1='';};} catch(err) {};try{voc_s2=urlcorte[5];if(urlcorte[5].indexOf(".htm") > -1){voc_s2='';};if(urlcorte[5].indexOf(".php") > -1){voc_s2='';};if(urlcorte[5].indexOf(".asp") > -1){voc_s2='';};if(urlcorte[5].indexOf(".php") > -1){voc_s2='';};} catch(err) {};try{voc_s3=urlcorte[6];if(urlcorte[6].indexOf(".htm") > -1){voc_s3='';};if(urlcorte[6].indexOf(".php") > -1){voc_s3='';};if(urlcorte[6].indexOf(".asp") > -1){voc_s3='';};if(urlcorte[6].indexOf(".php") > -1){voc_s3='';};} catch(err) {};voc_pr = 1;voc_pu ='';};var ns_site=voc_site||"";var voc_site=voc_site||"";var voc_se=voc_se||"";var voc_s1=voc_s1||"";var voc_s2=voc_s2||"";var voc_s3=voc_s3||"";var voc_s4=voc_s4||"";var voc_tn=voc_tn||"";var voc_tc=voc_tc||"";var voc_ed=voc_ed||"";var voc_au=voc_au||"";var voc_or=voc_or||"";var voc_pr=voc_pr||"";var voc_au=voc_au||"";var voc_fep=voc_fep||"";var voc_fem=voc_fem||"";var voc_pl=voc_pl||"";var voc_pu=voc_pu||"";var voc_ate=voc_ate||"";var voc_adp=voc_adp||"";var voc_adb=voc_adb||"";var voc_idi=voc_idi||"";tgm_website = "ABC";var voc_ho=0;voc_usrag=voc_usrag||"";voc_usrgen=voc_usrgen||"";voc_usrcp=voc_usrcp||"";voc_tusr=voc_tusr||"anonimo"; (document.referrer==('http://'+document.domain+'/') || document.referrer==('http://'+document.domain+'/index.asp') || document.referrer==('http://'+document.domain+'/index.php') ||document.referrer==('http://'+document.domain+'/index.html')) ? voc_ho = 1 : voc_ho = 0;var ns_http_status=ns_http_status||"";var voc_s4=normat(voc_s4);var voc_name=(voc_se!=''?voc_se+'.':'')+(voc_s1!=''?voc_s1+'.':'')+(voc_s2!=''?voc_s2+'.':'')+(voc_s3!=''?voc_s3+'.':'')+(voc_s4!=''?voc_s4+'.':'')+voc_tn;var voc_pw_pid = '';var voc_pw_meter = '';var voc_pw_count = '';var voc_pw_max = '';var voc_pw_result = '';var voc_pw_cookie = '';var voc_usrid="";var voc_usrser="";var voc_usrsvs="";try {if(typeof vocUserGetData=='function'){voc_usrid=vocUserGetData('uid')||"";voc_usrid=voc_usrid||'';voc_usrid=voc_usrid.replace(/=/g,".");};var voc_tusr=""; (typeof getUserType=='function')?voc_tusr=getUserType():voc_tusr="anonimo";voc_tusr=voc_tusr||"";var voc_usrcp=""; (typeof vocUserGetData=='function')?voc_usrcp=vocUserGetData('zip'):voc_usrcp="";voc_usrcp=voc_usrcp||"";var voc_usrgen=""; (typeof vocUserGetData=='function')?voc_usrgen=vocUserGetData('gender'):voc_usrgen="";voc_usrgen=voc_usrgen||"";var voc_usrag=""; (typeof vocUserGetData=='function')?voc_usrag=vocUserGetData('age'):voc_usrag="";voc_usrag=voc_usrag||"";} catch(err) {};var voc_adb=0; if(typeof checkAdBlock=='undefined') {voc_adb=1;};
		if(typeof window.Krux=='undefined'){voc_krux=0;};var lineaurl="";var outbraind=1;if(document.location.href.indexOf("/20")>-1){lineaurl = window.location.href;lineaurl =lineaurl.replace("www-origin", "www");lineaurl =lineaurl.replace("www.abc.es", "www.abc.es"); lineaurl =lineaurl.replace("sevilla.abc.es", "sevilla.abc.es");lineaurl =lineaurl.replace("sevilla-origin.abc.es", "sevilla.abc.es");lineaurl =lineaurl.replace("www.abcdesevilla.es", "sevilla.abc.es"); }
		// ]]>
	</script>
	<script type="text/javascript">
		// <![CDATA[
		function udm_(e){var t="comScore=",n=document,r=n.cookie,i="",s="indexOf",o="substring",u="length",a=2048,f,l="&ns_",c="&",h,p,d,v,m=window,g=m.encodeURIComponent||escape;if(r[s](t)+1)for(d=0,p=r.split(";"),v=p[u];d<v;d++)h=p[d][s](t),h+1&&(i=c+unescape(p[d][o](h+t[u])));e+=l+"_t="+ +(new Date)+l+"c="+(n.characterSet||n.defaultCharset||"")+"&c8="+g(n.title)+i+"&c7="+g(n.URL)+"&c9="+g(n.referrer),e[u]>a&&e[s](c)>0&&(f=e[o](0,a-8).lastIndexOf(c),e=(e[o](0,f)+l+"cut="+g(e[o](f+1)))[o](0,a)),n.images?(h=new Image,m.ns_p||(ns_p=h),h.src=e):n.write("<","p","><",'img src="',e,'" height="1" width="1" alt="*"',"><","/p",">")};udm_('http'+(document.location.href.charAt(4)=='s'?'s://sb':'://b')+'.scorecardresearch.com/b?c1=2&c2=7715761&ns_site='+ns_site+'&voc_site='+voc_site+'&name='+voc_name+'&voc_se='+voc_se+'&voc_s1='+voc_s1+'&voc_s2='+voc_s2+'&voc_s3='+voc_s3+'&voc_s4='+voc_s4+'&voc_tn='+voc_tn+'&voc_ho='+voc_ho+'&voc_tc='+voc_tc+'&voc_ed='+voc_ed+'&voc_au='+voc_au+'&voc_fep='+voc_fep+'&voc_fem='+voc_fem+'&voc_or='+voc_or+'&voc_pr='+voc_pr+'&voc_pl='+voc_pl+'&voc_pu='+voc_pu+'&voc_usrid='+voc_usrid+'&voc_tusr='+voc_tusr+'&voc_usrcp='+voc_usrcp+'&voc_usrgen='+voc_usrgen+'&voc_usrag='+voc_usrag+'&voc_ate='+voc_ate+'&voc_adb='+voc_adb+''+'&voc_krux='+voc_krux+'');
		function ns_onclick(q,f,u,b,o){var i=window,l=i.ns_p,m=l&&l.src,s="&ns_",h=document.referrer.replace(/\/$/,""),f=f||q.href,o=o||"",j={t:0,o:0},e=eventURL=c1_match=c2_match="",c=/\bc1=[^&]+\b/i,g=/\bc2=[^&]+\b/i,p=(i.encodeURIComponent?encodeURIComponent:escape),n="3.1212.07";if(m&&(c1_match=l.src.match(c))&&!c.test(u)){e+="&"+c1_match}if(m&&(c2_match=l.src.match(g))&&!g.test(u)){e+="&"+c2_match}if(m){var t=l.src,k=t.indexOf("?");eventURL=t.substr(0,k>-1?k:t.length)+"?"}eventURL=[eventURL,u,e,s,"type=",b,s,"action=view",s,"_t=",+new Date,h?s+"referrer="+p(h):"",s,"sc_sv=",n,s,"sc_href=",p(f).substr(0,1000)].join("");var r=q&&q.target?q.target.replace(/^_/,""):"self",d=new Image();if(i[r]){j.t=(function(w,v,a){return function(){clearTimeout(a.o);d.onload=d.onerror=function(){return};i[w].location.href=v}})(r,f,j);j.o=setTimeout(j.t,5000);d.onload=d.onerror=j.t}else{i.open(f,r,o)}d.src=eventURL;return false};
		// ]]>
	</script>
	<noscript>
		<p><img src="https://sb.scorecardresearch.com/p?c1=2&c2=7715761&cv=2.0&cj=1&ns_site=abc-es&voc_site=abc-es&amp;voc_se=&amp;voc_s1=&amp;voc_s2=&amp;voc_s3=&amp;voc_s4=&amp;voc_tn=&amp;voc_ho=&amp;voc_tc=&amp;voc_ed=&amp;voc_au=&amp;voc_fep=&amp;voc_fem=&amp;voc_or=&amp;voc_pr=&amp;voc_pl=&amp;voc_pu=&amp;voc_usrid=&amp;voc_tusr=&amp;voc_ate=&amp;voc_usrag=&amp;voc_usrcp=&amp;voc_usrgen=&amp;" /></p>
	</noscript>
	<div id="estadisticas"></div>
	<script>
		if (voc_tc=="noticia"){Kruxinit = {'site': dataLayer[0].Site,'section': dataLayer[0].Seccion,'subsection': dataLayer[0].Subseccion,'type' : dataLayer[0].Tipo};}else{Kruxinit = {'site': tgm_website,'section': tgm_section,'subsection': tgm_subsection,'type' : tgm_type};};DigitalContext.init(Kruxinit);var context = DigitalContext.getContext();
	</script>


	<noscript><img src="https://vocento.d3.omtrdc.net/b/ss/vocabces,voces/1/G.4--NS/1111111?pageName=&g= " width="1" height="1" border="0" /></noscript>

	<!-- TAGMANAGER -->
	<script>
		(function(w,d,s,l,i){w[l]=w[l]||[];w[l].push({'gtm.start':new Date().getTime(),event:'gtm.js'});var f=d.getElementsByTagName(s)[0],j=d.createElement(s),dl=l!='dataLayer'?'&l='+l:'';j.async=true;j.src='//www.googletagmanager.com/gtm.js?id='+i+dl;f.parentNode.insertBefore(j,f);})(window,document,'script','dataLayer','GTM-TMXBMF');
	</script>
	<!-- FIN AÑADIR ANALÍTICA, COMSCORE Y TAGMANAGER -->
	<div id="sidebar_patrocinadores_top"><?php dynamic_sidebar( 'sidebar-very-top' ); ?></div>
	<div id="widget-container-head">
		<?php dynamic_sidebar( 'sidebar-head' ); ?>
	</div>
	<header id="blog-header">
		<div class="inner">
			<div id="hamburger-toggler-xs">
				<div class="inner">
					<span></span>
					<span></span>
					<span></span>
					<span></span>
				</div>
			</div>
			<?php if ( is_front_page() && is_home() ) : ?>
				<h1 class="site-title"><a href="<?php echo esc_url( home_url( '/' ) ); ?>" rel="home"><?php bloginfo( 'name' ); ?></a></h1>
			<?php else : ?>
				<p class="site-title"><a href="<?php echo esc_url( home_url( '/' ) ); ?>" rel="home"><?php bloginfo( 'name' ); ?></a></p>
			<?php endif; ?>
			<span class="sidebar-patrocinadores"><?php dynamic_sidebar( 'sidebar-patrocinadores' ); ?></span>
			<div id="hamburger-toggler">
				<div class="inner">
					<span></span>
					<span></span>
					<span></span>
					<span></span>
				</div>
			</div>
			<div id="header-user-info" class="gigya-login-link" style="cursor:pointer;">
				<img class="gigya-user-thumbnail avatar" style="width: 60px; height: 60px;">
			</div>
			<nav id="menu-container">
				<div class="inner">
					<div id="main-menu">
						<?php
							wp_nav_menu( array(
								'theme_location' => 'main-menu',
								'menu_class'     => 'main-menu',
							) );
						?>
					</div>
					<div id="hamburger-menu">
						<i class="hide-xs fa-close fa"></i>
						<div class="hamburger-title"></div>
						<?php
							wp_nav_menu( array(
								'theme_location' => 'hamburger-menu',
								'menu_class'     => 'hamburger-menu',
							) );
						?>
						<div class="redes-sociales">
							<span class="redes-title">Compártelo en tu red favorita:</span>
							<?php dynamic_sidebar( 'redes-sociales' ); ?>
						</div>
					</div>
				</div>
			</nav>
		</div>
	</header>