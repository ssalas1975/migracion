"use strict";(Array.isArray(globalThis.webpackChunkwp_event_solution)?globalThis.webpackChunkwp_event_solution:globalThis.webpackChunkwp_event_solution=[]).push([[8856],{11883(e,t,n){var i=n(51609),a=n(6836);n.d(t,["A",0,({height:e=22,width:t=22})=>(0,a.EZ)(()=>(({height:e,width:t})=>(0,i.createElement)("svg",{xmlns:"http://www.w3.org/2000/svg",width:"20",height:"20",fill:"none",viewBox:"0 0 20 20"},(0,i.createElement)("path",{stroke:"currentColor",strokeLinecap:"round",strokeLinejoin:"round",strokeWidth:"1.5",d:"M6.25 4.121h7.083c.69 0 1.25.56 1.25 1.25v1.25M12.5 10.788h-5M10 14.121H7.5"}),(0,i.createElement)("path",{stroke:"currentColor",strokeLinecap:"round",strokeWidth:"1.5",d:"M15.414 1.667H5.256c-.414 0-.837.06-1.172.306-1.062.78-1.88 2.517-.228 4.086.464.44 1.112.6 1.75.6h9.63c.662 0 1.847.095 1.847 2.114v6.211a3.34 3.34 0 0 1-3.33 3.35H6.226c-1.836 0-3.172-1.298-3.277-3.274L2.922 4.304"})))({height:e,width:t}))])},70228(e,t,n){var i=n(51609),a=n(77278),o=n(16370),r=n(47152),l=n(75063);n.d(t,["A",0,()=>(0,i.createElement)(r.A,{gutter:[16,16]},[...Array(3)].map((e,t)=>(0,i.createElement)(o.A,{xs:24,sm:12,md:8,key:t},(0,i.createElement)(a.A,{style:{borderRadius:8}},(0,i.createElement)(l.A.Avatar,{active:!0,size:"large",shape:"circle",style:{marginBottom:16,marginRight:16}}),(0,i.createElement)(l.A.Input,{style:{width:200,marginBottom:8},active:!0}),(0,i.createElement)(l.A,{paragraph:{rows:4}}),(0,i.createElement)("div",{style:{display:"flex",gap:10,alignItems:"center",marginTop:16}},(0,i.createElement)(l.A.Button,{style:{width:100},active:!0}),(0,i.createElement)(l.A.Button,{style:{width:100},active:!0}))))))])},19575(e,t,n){var i=n(52619),a=n(27723),o=n(64282);n.d(t,["A",0,async(e,t,n={})=>{try{const a=await o.A.extensions.updateExtension({name:e,status:t,...n});return(0,i.doAction)("eventin_notification",{type:"success",message:a?.message}),!0}catch(e){return(0,i.doAction)("eventin_notification",{type:"error",message:e?.message||(0,a.__)("Update failed! Please check the plugin list and try again.","wp-event-solution")}),!1}}])},43129(e,t,n){n.d(t,{A:()=>s});var i=n(51609),a=n(56427),o=n(92911),r=n(18062),l=n(27154);function s(e){const{title:t}=e;return(0,i.createElement)(a.Fill,{name:l.PQ},(0,i.createElement)(o.A,{justify:"space-between",align:"center",wrap:"wrap",gap:20},(0,i.createElement)(r.A,{title:t})))}},10110(e,t,n){var i=n(51609),a=(n(27723),n(53441)),o=n(21409),r=n(42247),l=n(53303);n.d(t,["A",0,()=>(0,i.createElement)(i.Fragment,null,(0,i.createElement)(a.A,null),(0,i.createElement)(o.A,null),(0,i.createElement)(r.A,null),(0,i.createElement)(l.A,null))])},53303(e,t,n){var i=n(51609),a=n(27723),o=n(29491),r=n(47143),l=n(86087),s=n(16370),p=n(47152),d=n(39041),c=n(56621),m=n(70228);const u=(0,r.withDispatch)(e=>{const t=e("eventin/global");return{invalidatePluginList:()=>t.invalidateResolution("getPluginList")}}),g=(0,r.withSelect)(e=>({pluginsList:e("eventin/global").getPluginList()})),x=(0,o.compose)(g,u)(e=>{const{pluginsList:t,invalidatePluginList:n}=e||{},[o,r]=(0,l.useState)(!0);return(0,l.useEffect)(()=>{null!=t&&r(!1)},[t]),o?(0,i.createElement)(m.A,null):(0,i.createElement)(d.YH,null,(0,i.createElement)("h3",null,(0,a.__)("Our plugins","wp-event-solution")),(0,i.createElement)("div",{className:"etn-module-section"},(0,i.createElement)(p.A,{gutter:[30,30]},t.map(e=>(0,i.createElement)(s.A,{key:e.name,xs:24,sm:12,xl:8},(0,i.createElement)(c.A,{...e,invalidatePluginList:n}))))))});n.d(t,["A",0,x])},42247(e,t,n){var i=n(51609),a=n(27723),o=n(52741),r=n(92911),l=n(8228),s=n(39041);const p=()=>(0,i.createElement)("span",{className:"anticon"},(0,i.createElement)("svg",{width:14,height:14,viewBox:"0 0 14 14",fill:"none",xmlns:"http://www.w3.org/2000/svg"},(0,i.createElement)("path",{d:"M2.333 7.583L5.25 10.5l6.417-7",stroke:"#2F82FF",strokeWidth:"2",strokeLinecap:"round",strokeLinejoin:"round"}))),d=()=>(0,i.createElement)("span",{className:"anticon"},(0,i.createElement)("svg",{width:16,height:16,viewBox:"0 0 16 16",fill:"none",xmlns:"http://www.w3.org/2000/svg"},(0,i.createElement)("path",{d:"M9.333 1.333L2.667 9.333H8l-1.333 5.334 6.666-8H8l1.333-5.334z",stroke:"#fff",strokeWidth:"1.5",strokeLinecap:"round",strokeLinejoin:"round"}))),c=[(0,a.__)("Smart AI Booking — Let clients book 24/7 without back-and-forth emails","wp-event-solution"),(0,a.__)("Multi-Calendar Sync — Google, Outlook & iCal synced in real time","wp-event-solution"),(0,a.__)("Team Scheduling — Assign staff, manage availability across your whole team","wp-event-solution"),(0,a.__)("Automated Reminders — Reduce no-shows with SMS & email notifications","wp-event-solution"),(0,a.__)("Analytics Dashboard — Track revenue, peak hours & booking trends","wp-event-solution")];n.d(t,["A",0,()=>{const e=(0,l.A)("/images/timetics-banner.webp");return(0,i.createElement)(i.Fragment,null,(0,i.createElement)(s.c5,null,(0,a.__)("Our SaaS","wp-event-solution")),(0,i.createElement)(s.HF,null,(0,i.createElement)(s.Qe,{align:"center",justify:"space-between",gap:64},(0,i.createElement)(s.Fh,{vertical:!0,gap:20},(0,i.createElement)(s.RJ,{align:"center",gap:8},(0,i.createElement)("span",{className:"etn-eyebrow-dot"}),(0,i.createElement)("span",{className:"etn-eyebrow-text"},(0,a.__)("AI-Powered Scheduling","wp-event-solution"))),(0,i.createElement)(r.A,{vertical:!0,gap:8},(0,i.createElement)(s.Ix,{align:"center",gap:12},(0,i.createElement)("h2",{className:"etn-saas-title"},(0,a.__)("Timetics AI","wp-event-solution")),(0,i.createElement)(s.JO,{align:"center"},(0,i.createElement)("span",{className:"etn-version-text"},(0,a.__)("v2.0","wp-event-solution")))),(0,i.createElement)(s.nZ,null)),(0,i.createElement)(s.DS,null,(0,a.__)("Timetics AI is your intelligent appointment scheduling assistant. Automate bookings, sync calendars, manage services, and delight your clients — all in one place.","wp-event-solution")),(0,i.createElement)(o.A,{style:{margin:0}}),(0,i.createElement)(r.A,{vertical:!0,gap:12},c.map((e,t)=>(0,i.createElement)(s.tR,{key:t,align:"center",gap:10},(0,i.createElement)(s.Ng,{align:"center",justify:"center"},(0,i.createElement)(p,null)),(0,i.createElement)("span",{className:"etn-feature-text"},e)))),(0,i.createElement)(s.uC,{align:"center",gap:12},(0,i.createElement)(s.uc,{type:"primary",size:"large",icon:(0,i.createElement)(d,null),href:"https://app.timetics.ai/sign-up",target:"_blank",rel:"noopener noreferrer"},(0,a.__)("Get Started Free","wp-event-solution")),(0,i.createElement)(s.i_,{size:"large",href:"https://timetics.ai/",target:"_blank",rel:"noopener noreferrer"},(0,a.__)("Learn more","wp-event-solution")))),(0,i.createElement)(s.su,null,(0,i.createElement)("img",{src:e,alt:(0,a.__)("Timetics AI Scheduling","wp-event-solution")})))))}])},21409(e,t,n){var i=n(51609),a=n(27723),o=n(54725),r=n(8228),l=n(39041);const s=()=>(0,i.createElement)("svg",{width:"14",height:"14",viewBox:"0 0 14 14",fill:"none",xmlns:"http://www.w3.org/2000/svg"},(0,i.createElement)("rect",{x:"1",y:"5",width:"12",height:"8",rx:"1.5",fill:"white",opacity:"0.95"}),(0,i.createElement)("rect",{x:"0.5",y:"3.5",width:"13",height:"2",rx:"1",fill:"white"}),(0,i.createElement)("line",{x1:"7",y1:"3.5",x2:"7",y2:"13",stroke:"rgba(47,130,255,0.35)",strokeWidth:"1"}),(0,i.createElement)("path",{d:"M7 3.5C7 2 5.5 1 4.5 2S4 3.5 7 3.5",fill:"white",opacity:"0.9"}),(0,i.createElement)("path",{d:"M7 3.5C7 2 8.5 1 9.5 2S10 3.5 7 3.5",fill:"white",opacity:"0.9"})),p=()=>(0,i.createElement)("svg",{width:"16",height:"16",viewBox:"0 0 16 16",fill:"none",stroke:"#1a202c",strokeWidth:"1.5",strokeLinecap:"round",strokeLinejoin:"round",xmlns:"http://www.w3.org/2000/svg"},(0,i.createElement)("path",{d:"M2 6.5h12v8H2z"}),(0,i.createElement)("path",{d:"M1 4.5h14v2H1z"}),(0,i.createElement)("line",{x1:"8",y1:"4.5",x2:"8",y2:"14.5"}),(0,i.createElement)("path",{d:"M8 4.5C8 2.5 5.5 1.5 5 2.5S5.5 4.5 8 4.5"}),(0,i.createElement)("path",{d:"M8 4.5C8 2.5 10.5 1.5 11 2.5S10.5 4.5 8 4.5"}));n.d(t,["A",0,()=>{const e=(0,r.A)("/images/referral-image.svg");return(0,i.createElement)(l.bZ,null,(0,i.createElement)("span",{className:"refer-top-left-shape"},(0,i.createElement)(o.TWG,null)),(0,i.createElement)("span",{className:"refer-bottom-right-shape"},(0,i.createElement)(o.aYt,null)),(0,i.createElement)(l.c0,{align:"center",justify:"space-between"},(0,i.createElement)(l.ry,{vertical:!0,gap:20},(0,i.createElement)(l.vx,{align:"center",gap:6},(0,i.createElement)(s,null),(0,i.createElement)("span",{className:"etn-refer-badge-text"},(0,a.__)("30% Commission","wp-event-solution"))),(0,i.createElement)("div",null,(0,i.createElement)(l.gR,null,(0,a.__)("Refer & Earn","wp-event-solution")),(0,i.createElement)(l.Le,null,(0,a.__)("Share our plugin with your audience and earn a generous 30% commission for every successful sale.","wp-event-solution"))),(0,i.createElement)(l.Up,{type:"primary",size:"large",href:"https://themewinter.com/affiliate-program/",target:"_blank",rel:"noopener noreferrer",icon:(0,i.createElement)(p,null),iconPosition:"end"},(0,a.__)("Join Affiliate Program","wp-event-solution"))),(0,i.createElement)(l.Gi,null,(0,i.createElement)("img",{src:e,alt:(0,a.__)("Refer and earn illustration","wp-event-solution")}))))}])},53441(e,t,n){var i=n(51609),a=n(27723),o=n(54725),r=n(39041),l=n(8228);n.d(t,["A",0,()=>{const e=(0,l.A)("/images/about_us_image.webp");return(0,i.createElement)(r.gV,null,(0,i.createElement)("span",{className:"about-top-right-shape"},(0,i.createElement)(o.TWG,null)),(0,i.createElement)("span",{className:"about-bottom-shape"},(0,i.createElement)(o.aYt,null)),(0,i.createElement)("div",{className:"about-content-wrapper"},(0,i.createElement)("div",{className:"about-content"},(0,i.createElement)("h3",null,(0,a.__)("About Our Company","wp-event-solution")),(0,i.createElement)("p",null,(0,a.__)("Arraytics is a software company founded in 2013, specializing in WordPress, AI, Machine Learning, SaaS, and mobile applications. We’re committed to delivering high-quality tech solutions that help businesses grow and simplify people’s lives.","wp-event-solution")),(0,i.createElement)("p",null,(0,a.__)("Today, our products are trusted by nearly 70,000 customers across 120+ countries, powered by a passionate team of 30+ experts with over 12 years of industry experience. We’re proud to be a Level 12 author on Envato.","wp-event-solution"))),(0,i.createElement)("div",{className:"about-image"},(0,i.createElement)("img",{src:e,alt:(0,a.__)("About Image","wp-event-solution")}),(0,i.createElement)("span",{className:"about-image-u-shape"},(0,i.createElement)(o.GVO,null)))))}])},64001(e,t,n){var i=n(6836),a=n(27723);const o=[{title:(0,a.__)("An Introduction to Eventin","wp-event-solution"),description:(0,a.__)("New to Eventin? Start here. This quick guide breaks down how Eventin works and shows you how to build your first event in minutes.","wp-event-solution"),docs_link:"https://themewinter.com/docs/plugins/plugin-docs/eventin/introductions-of-eventin/",video_link:"https://www.youtube.com/watch?v=Vc2chtcGLDU"},{title:(0,a.__)("How to install & activate extensions","wp-event-solution"),description:(0,a.__)("Get the most out of Eventin. Learn how to install premium or free extensions to expand functionality like Zoom, ticketing, and automation tools.","wp-event-solution"),docs_link:"https://themewinter.com/docs/plugins/plugin-docs/gettings-started/plugin-installation/",video_link:"https://www.youtube.com/watch?v=Qp1iRy1Ongw"},{title:(0,a.__)("Eventin Setup Walkthrough","wp-event-solution"),description:(0,a.__)("A hands-on guide to walk you through the essential setup: event creation, calendar sync, ticket templates, and speaker layouts.","wp-event-solution"),docs_link:"https://themewinter.com/docs/plugins/plugin-docs/gettings-started/plugin-installation/",video_link:"https://www.youtube.com/watch?v=Qp1iRy1Ongw"},{title:(0,a.__)("Ticket Manage","wp-event-solution"),group:"tickets",docs_link:"https://themewinter.com/docs/plugins/plugin-docs/event/create-event-tickets-free-paid/",video_link:"https://www.youtube.com/watch?v=Sq-fXHeakoM"},{title:(0,a.__)("Zoom Integration","wp-event-solution"),group:"online",docs_link:"https://themewinter.com/docs/plugins/plugin-docs/integration/zoom-meeting-2/",video_link:"https://www.youtube.com/watch?v=RGApyZO5bGE&list=PLW54c-mt4ObDYahEXLuOjzYoygbe7Nz4C&index=9&pp=iAQB"},{title:(0,a.__)("Google Meet Integration","wp-event-solution"),group:"online",docs_link:"https://themewinter.com/docs/plugins/plugin-docs/integration/google-meet/",video_link:"https://www.youtube.com/watch?v=7RCx6yIKULY"},{title:(0,a.__)("Attendee QR","wp-event-solution"),group:"tickets",docs_link:"https://themewinter.com/docs/plugins/plugin-docs/attendee/qr-code/",video_link:"https://www.youtube.com/watch?v=tE6rjoZwnRY&list=PLW54c-mt4ObDYahEXLuOjzYoygbe7Nz4C&index=1&pp=iAQB0gcJCfYJAYcqIYzv"},{title:(0,a.__)("Event Template Setup","wp-event-solution"),group:"design",docs_link:"https://themewinter.com/docs/plugins/plugin-docs/template-builder/how-to-create-event-templates/",video_link:"https://www.youtube.com/watch?v=0JUdhlaBOMs&pp=0gcJCfsJAYcqIYzv"},{title:(0,a.__)("Certificate Builder","wp-event-solution"),group:"design",docs_link:"https://themewinter.com/docs/plugins/plugin-docs/template-builder/certificate-builder-for-attendee/",video_link:"https://www.youtube.com/watch?v=ETWc7ho7Kyc&list=PLW54c-mt4ObDYahEXLuOjzYoygbe7Nz4C&index=8&pp=iAQB"},{title:(0,a.__)("Organizer & Speaker Setup","wp-event-solution"),group:"people",docs_link:"https://themewinter.com/docs/plugins/plugin-docs/speakers-and-organizers/how-to-create-eventin-speaker/",video_link:"https://www.youtube.com/watch?v=Naq6znx-oRg"},{title:(0,a.__)("Seatmap Integration","wp-event-solution"),group:"tickets",docs_link:"https://themewinter.com/docs/plugins/plugin-docs/visual-seat-map/visual-seat-plan/",video_link:"https://www.youtube.com/watch?v=Vc2chtcGLDU&list=PLW54c-mt4ObDYahEXLuOjzYoygbe7Nz4C&index=14"},{title:(0,a.__)("Dokan Setup","wp-event-solution"),group:"people",docs_link:"https://themewinter.com/docs/plugins/plugin-docs/integration/multivendor-event-marketplace/",video_link:"https://www.youtube.com/watch?v=OfOoL6b0nwc&t=9s"},{title:(0,a.__)("Attendee Extra Field","wp-event-solution"),group:"tickets",docs_link:"https://themewinter.com/docs/plugins/plugin-docs/attendee/how-to-add-attendee-extra-fields/",video_link:"https://www.youtube.com/watch?v=Vc2chtcGLDU&list=PLW54c-mt4ObDYahEXLuOjzYoygbe7Nz4C&index=14"},{title:(0,a.__)("RSVP Setup","wp-event-solution"),group:"tickets",docs_link:"https://themewinter.com/docs/plugins/plugin-docs/rsvp-settings/single-event-settings/",video_link:"https://www.youtube.com/watch?v=Qjoue63-O4A&list=PLW54c-mt4ObDYahEXLuOjzYoygbe7Nz4C&index=13&pp=iAQB"},{title:(0,a.__)("Event Email Automation","wp-event-solution"),group:"people",docs_link:"https://themewinter.com/docs/plugins/plugin-docs/email-settings/automation/",video_link:"https://www.youtube.com/watch?v=e3OSwa1h0xU&list=PLW54c-mt4ObDYahEXLuOjzYoygbe7Nz4C&index=11&pp=iAQB"},{title:(0,a.__)("Hybrid Event Setup","wp-event-solution"),group:"online",docs_link:"https://themewinter.com/docs/plugins/plugin-docs/event/how-to-create-a-hybrid-event-in-eventin/",video_link:"https://www.youtube.com/watch?v=qysoO3ZVAYY&list=PLW54c-mt4ObDYahEXLuOjzYoygbe7Nz4C&index=5&pp=iAQB"}],r=[{image:(0,i.QF)("/images/pid1984.webp"),content:(0,a.__)("The free version outperforms many paid options, and has great performance. Works beautifully, looks great, and integrates with any theme I’ve tried. Great work, folks!.","wp-event-solution"),author:"Pid1984",rating:5},{image:(0,i.QF)("/images/rio_mastri.webp"),content:(0,a.__)("I have researched numerous event plugins to meet specific needs, and I have found that Eventin provides all the features necessary for creating a variety of event website types.","wp-event-solution"),author:"Rio Mastri",rating:5},{image:(0,i.QF)("/images/tony_brown.webp"),content:(0,a.__)("Arraytics has truly impressed me. their solutions work seamlessly, n their support team is absolutely topnotch. Any time I've had a question or a minor issue, theyve been incredibly responsive, knowledgeable, and genuinely eager to help. It's rare to find a company that combines excellent products with such outstanding customer service. Highly recommend.","wp-event-solution"),author:"Tony Brown ",rating:5},{image:(0,i.QF)("/images/Oyiadika_Millionaire.webp"),content:(0,a.__)("To be very honest, I have never seen a great support team than Arraytics support team. From the very day i started using the plugins, they have been very helpful on every issues i bring to them and fix it in less than no time to get my website fully active without any issues again... I would recommend to anyone who is interested in trying out their plugins.","wp-event-solution"),author:"Oyiadika Millionaire I.",rating:5}];n.d(t,["E",0,o,"r",0,r])},67743(e,t,n){var i=n(69815);const a="var(--etn-primary-text, #6b2ee5)",o="var(--etn-primary-bg, #f2e8ff)",r="var(--etn-text, #1f2129)",l="var(--etn-text-secondary, #5b5f6e)",s="var(--etn-text-muted, #8a8e9c)",p=i.A.section`
	margin-top: 40px;
	padding: 40px;
	background: var(--etn-surface, #fff);
	border-radius: 8px;

	@media screen and ( max-width: 768px ) {
		padding: 24px 16px;
	}
`,d=i.A.div`
	display: flex;
	justify-content: space-between;
	align-items: flex-end;
	gap: 16px;
	flex-wrap: wrap;
	margin-bottom: 28px;

	h2 {
		margin: 0 0 6px;
		font-size: 24px;
		line-height: 32px;
		font-weight: 600;
		color: ${r};
	}

	p {
		margin: 0;
		font-size: 14px;
		line-height: 22px;
		color: ${l};
	}
`,c=i.A.a`
	display: inline-flex;
	align-items: center;
	gap: 6px;
	font-size: 14px;
	font-weight: 500;
	color: ${a};
	text-decoration: none;

	&:hover {
		color: ${a};
		text-decoration: underline;
	}

	&:focus-visible {
		outline: 2px solid ${a};
		outline-offset: 2px;
		border-radius: 4px;
	}
`,m=i.A.h3`
	margin: 0 0 12px;
	font-size: 15px;
	line-height: 22px;
	font-weight: 600;
	color: ${r};
`,u=i.A.ol`
	list-style: none;
	margin: 0 0 40px;
	padding: 24px;
	display: grid;
	grid-template-columns: repeat( 3, minmax( 0, 1fr ) );
	gap: 24px;
	background: ${o};
	border-radius: 12px;

	@media screen and ( max-width: 1024px ) {
		grid-template-columns: 1fr;
		gap: 16px;
		padding: 16px;
	}
`,g=i.A.li`
	position: relative;
	display: flex;
	flex-direction: column;
	margin: 0;
	padding: 20px;
	background: var(--etn-surface, #fff);
	border-radius: 10px;

	/* Line that joins one step to the next (wide screens only). */
	&:not( :last-child )::after {
		content: '';
		position: absolute;
		top: 36px;
		right: -24px;
		width: 24px;
		height: 2px;
		background: ${a};
		opacity: 0.35;
	}

	@media screen and ( max-width: 1024px ) {
		&::after {
			display: none;
		}
	}
`,x=i.A.span`
	display: inline-flex;
	align-items: center;
	justify-content: center;
	width: 32px;
	height: 32px;
	margin-bottom: 14px;
	border-radius: 50%;
	background: ${a};
	color: #fff;
	font-size: 14px;
	font-weight: 600;
`,h=i.A.h4`
	margin: 0 0 8px;
	font-size: 16px;
	line-height: 24px;
	font-weight: 600;
	color: ${r};
`,w=i.A.p`
	flex: 1;
	margin: 0 0 18px;
	font-size: 13px;
	line-height: 20px;
	color: ${l};
`,v=i.A.div`
	display: flex;
	align-items: center;
	gap: 16px;
	flex-wrap: wrap;
`,f=i.A.a`
	display: inline-flex;
	align-items: center;
	gap: 8px;
	height: 34px;
	padding: 0 14px;
	border-radius: 6px;
	background: ${a};
	color: #fff;
	font-size: 13px;
	font-weight: 500;
	text-decoration: none;

	&:hover {
		color: #fff;
		filter: brightness( 1.1 );
	}

	&:focus-visible {
		outline: 2px solid ${a};
		outline-offset: 2px;
	}
`,b=i.A.div`
	display: grid;
	grid-template-columns: repeat( 4, minmax( 0, 1fr ) );
	gap: 24px 32px;

	@media screen and ( max-width: 1200px ) {
		grid-template-columns: repeat( 2, minmax( 0, 1fr ) );
	}

	@media screen and ( max-width: 600px ) {
		grid-template-columns: 1fr;
	}
`,y=i.A.div`
	min-width: 0;
`,_=i.A.h4`
	display: flex;
	align-items: center;
	gap: 8px;
	margin: 0 0 6px;
	padding-bottom: 10px;
	border-bottom: 1px solid ${"var(--etn-border-subtle, #e8e8ef)"};
	font-size: 13px;
	line-height: 20px;
	font-weight: 600;
	color: ${s};

	.anticon {
		color: ${a};
		font-size: 15px;
	}
`,E=i.A.ul`
	list-style: none;
	margin: 0;
	padding: 0;
`,k=i.A.li`
	display: flex;
	align-items: center;
	justify-content: space-between;
	gap: 8px;
	margin: 0;
	padding: 6px 4px 6px 8px;
	border-radius: 6px;

	&:hover {
		background: var(--etn-bg-subtle, #f6f6f9);
	}

	span {
		min-width: 0;
		font-size: 14px;
		line-height: 22px;
		color: ${r};
	}
`,A=i.A.div`
	display: flex;
	flex-shrink: 0;
	gap: 2px;
`,z=i.A.a`
	display: inline-flex;
	align-items: center;
	justify-content: center;
	width: 30px;
	height: 30px;
	border-radius: 6px;
	color: ${s};
	font-size: 15px;

	&:hover {
		color: ${a};
		background: ${o};
	}

	&:focus-visible {
		outline: 2px solid ${a};
		outline-offset: 1px;
		color: ${a};
	}
`;n.d(t,["AX",0,z,"Av",0,f,"Hl",0,k,"IA",0,_,"JR",0,h,"LQ",0,u,"QO",0,x,"Ur",0,p,"WL",0,m,"X3",0,d,"Yq",0,c,"_2",0,w,"eK",0,b,"ed",0,v,"fW",0,y,"pn",0,g,"rF",0,A,"tz",0,E])},88976(e,t,n){var i=n(51609),a=n(27723),o=n(32099),r=n(47953),l=n(57290),s=n(46044),p=n(66070),d=n(10686),c=n(38361),m=n(74886),u=n(49487),g=n(64001),x=n(67743);const h=g.E.filter(e=>!e.group),w=[{key:"tickets",label:(0,a.__)("Tickets & attendees","wp-event-solution"),icon:(0,i.createElement)(d.A,null)},{key:"online",label:(0,a.__)("Online & hybrid events","wp-event-solution"),icon:(0,i.createElement)(m.A,null)},{key:"design",label:(0,a.__)("Design & templates","wp-event-solution"),icon:(0,i.createElement)(l.A,null)},{key:"people",label:(0,a.__)("Organizers & automation","wp-event-solution"),icon:(0,i.createElement)(c.A,null)}],v={target:"_blank",rel:"noopener noreferrer"};n.d(t,["A",0,()=>(0,i.createElement)(x.Ur,{"aria-labelledby":"etn-resources-title"},(0,i.createElement)(x.X3,null,(0,i.createElement)("div",null,(0,i.createElement)("h2",{id:"etn-resources-title"},(0,a.__)("Eventin Resources","wp-event-solution")),(0,i.createElement)("p",null,(0,a.__)("Step-by-step guides and short videos for every part of Eventin.","wp-event-solution"))),(0,i.createElement)(x.Yq,{href:"https://www.youtube.com/playlist?list=PLW54c-mt4ObDYahEXLuOjzYoygbe7Nz4C",...v},(0,i.createElement)(u.A,null),(0,a.__)("All video tutorials","wp-event-solution"))),(0,i.createElement)(x.WL,null,(0,a.__)("Start here","wp-event-solution")),(0,i.createElement)(x.LQ,null,h.map((e,t)=>(0,i.createElement)(x.pn,{key:e.title},(0,i.createElement)(x.QO,{"aria-hidden":"true"},t+1),(0,i.createElement)(x.JR,null,e.title),(0,i.createElement)(x._2,null,e.description),(0,i.createElement)(x.ed,null,(0,i.createElement)(x.Av,{href:e.video_link,...v},(0,i.createElement)(s.A,null),(0,a.__)("Watch video","wp-event-solution")),(0,i.createElement)(x.Yq,{href:e.docs_link,...v},(0,i.createElement)(r.A,null),(0,a.__)("Read guide","wp-event-solution")))))),(0,i.createElement)(x.WL,null,(0,a.__)("Guides by topic","wp-event-solution")),(0,i.createElement)(x.eK,null,w.map(e=>{const t=g.E.filter(t=>t.group===e.key);return t.length?(0,i.createElement)(x.fW,{key:e.key},(0,i.createElement)(x.IA,null,e.icon,e.label),(0,i.createElement)(x.tz,null,t.map(e=>(0,i.createElement)(x.Hl,{key:e.title},(0,i.createElement)("span",null,e.title),(0,i.createElement)(x.rF,null,(0,i.createElement)(o.A,{title:(0,a.__)("Read guide","wp-event-solution")},(0,i.createElement)(x.AX,{href:e.docs_link,"aria-label":(0,a.sprintf)(/* translators: %s: guide title */ /* translators: %s: guide title */
(0,a.__)("Read guide: %s","wp-event-solution"),e.title),...v},(0,i.createElement)(r.A,null))),(0,i.createElement)(o.A,{title:(0,a.__)("Watch video","wp-event-solution")},(0,i.createElement)(x.AX,{href:e.video_link,"aria-label":(0,a.sprintf)(/* translators: %s: guide title */ /* translators: %s: guide title */
(0,a.__)("Watch video: %s","wp-event-solution"),e.title),...v},(0,i.createElement)(p.A,null)))))))):null})))])},29705(e,t,n){var i=n(51609),a=(n(27723),n(61660)),o=n(88976);n.d(t,["A",0,()=>(0,i.createElement)(i.Fragment,null,(0,i.createElement)(a.A,null),(0,i.createElement)(o.A,null))])},61660(e,t,n){var i=n(51609),a=n(75093),o=n(7638),r=n(28266),l=n(55539),s=n(52619),p=n(27723),d=n(36877),c=n(5394),m=n(92911),u=n(40372),g=n(47767),x=n(64001),h=n(39041);n.d(t,["A",0,()=>{const e=localized_data_obj.admin_url+"admin.php?page=etn-wizard",{useBreakpoint:t}=u.Ay,n=t(),w=(0,g.Zp)();return(0,i.createElement)(h.wn,null,(0,i.createElement)(h.MN,null,(0,i.createElement)("h2",{level:3},(0,p.__)("Setup Wizard","wp-event-solution")),(0,i.createElement)("p",{style:{display:"block",marginBottom:"20px"}},(0,p.__)("Launch Eventin in minutes with our guided Setup Wizard.","wp-event-solution")," ",n.md&&(0,i.createElement)("br",null),(0,p.__)("From event settings to ticketing and payments — we’ll walk you ","wp-event-solution"),n.md&&(0,i.createElement)("br",null),(0,p.__)(" through everything step by step.","wp-event-solution")),(0,i.createElement)(m.A,{gap:12,wrap:"wrap"},(0,i.createElement)(o.Ay,{variant:a.zB,href:e,sx:{height:"48px",paddingInline:"24px",fontSize:"16px"}},(0,p.__)("Get started","wp-event-solution")),(0,i.createElement)(o.Ay,{variant:a.Vt,htmlType:"button",onClick:()=>{w("/dashboard"),(0,s.doAction)("eventin_start_tour")},sx:{height:"48px",paddingInline:"24px",fontSize:"16px"}},(0,p.__)("Take the tour again","wp-event-solution")))),(0,i.createElement)(h.xe,null,(0,i.createElement)(c.A,{autoplay:!0,draggable:!0,dotPosition:"bottom",autoplaySpeed:4e3,dots:{className:"slick-dots-bottom"}},x.r.map((e,t)=>(0,i.createElement)(h._f,{key:t},(0,i.createElement)(h.UC,null,e.content.slice(0,130),"..."),(0,i.createElement)(h.wi,null,(0,i.createElement)(d.A,{src:e.image,size:"large",icon:(0,i.createElement)(l.A,null)}),(0,i.createElement)(h.A8,null,(0,i.createElement)(h.UM,null,e.author),(0,i.createElement)(m.A,{gap:2,align:"center"},Array.from({length:e.rating}).map((e,t)=>(0,i.createElement)(r.A,{key:t,style:{color:"var(--etn-warning, #faad14)"}}))))))))))}])},78856(e,t,n){n.r(t),n.d(t,{default:()=>m});var i=n(51609),a=n(27723),o=n(86087),r=n(80560),l=n(75093),s=n(39041),p=n(29705),d=n(10110),c=n(43129);function m(){const[e,t]=(0,o.useState)("1"),n=[{key:"1",label:(0,a.__)("Getting Started","wp-event-solution"),children:(0,i.createElement)(p.A,null)},{key:"2",label:(0,a.__)("About us","wp-event-solution"),children:(0,i.createElement)(d.A,null)}];return(0,i.createElement)(s.ff,{className:"eventin-page-wrapper"},(0,i.createElement)(c.A,{title:(0,a.__)("1"===e?"Getting Started":"About us","wp-event-solution")}),(0,i.createElement)(s.MD,null,(0,i.createElement)(r.A,{defaultActiveKey:e,onTabClick:e=>t(e),items:n})),(0,i.createElement)(l._W,null))}},39041(e,t,n){var i=n(6836),a=n(69815),o=n(50400),r=n(77278),l=n(92911);const s=(0,i.QF)("/images/setup_wizard.webp"),p=(0,i.QF)("/images/welcome_image.webp"),d=(0,i.QF)("/images/setup_widget_bg.webp"),c=a.A.div`
	background-color: var(--etn-bg-page, #f4f6fa);
	padding: 12px 32px;
	min-height: 100vh;
`,m=(a.A.div`
	h3 {
		margin-top: 10px;
	}
	.etn-card-setup-wizard {
		position: relative;
		overflow: hidden;
		background-image: url( ${s} );
		background-position: 95% 100%;
		background-size: contain;
		background-repeat: no-repeat;

		@media screen and ( max-width: 1200px ) {
			background-position: 130% 0px;
			background-size: 72%;
		}
		@media screen and ( max-width: 992px ) {
			background-image: none;
		}
	}
	.etn-card-help-center {
		position: relative;
		overflow: hidden;
		background-image: url( ${p} );
		background-position: 100% 100%;
		background-size: contain;
		background-repeat: no-repeat;

		@media screen and ( max-width: 1200px ) {
			background-position: 130% 0px;
			background-size: 64%;
		}
		@media screen and ( max-width: 992px ) {
			background-image: none;
		}
	}
	.etn-card-help-cards {
		padding: 0px 40px;
		img {
			width: 80px;
			height: 80px;
		}
		@media screen and ( max-width: 992px ) {
			padding: 0px 10px;
			img {
				width: 50px;
				height: 50px;
			}
		}
	}
`,(0,a.A)(r.A)`
	border-radius: 8px;
	box-shadow: 0 4px 12px rgba( 0, 0, 0, 0.1 );
	text-align: center;
	margin-bottom: 0px;
	.ant-card-body {
		padding: 24px;
	}
	h3 {
		font-size: 18px;
		font-weight: bold;
	}
`,a.A.div`
	max-width: 1360px;
	margin: 0 auto;
	.ant-tabs-nav-wrap {
		background-color: var(--etn-surface, white);
		border-radius: 0px;
	}

	.ant-tabs-tab {
		font-size: 16px;
		font-weight: 500;
		padding: 16px 30px;
		color: var(--etn-text-secondary, #334155);
	}
`),u=a.A.div`
	position: relative;
	padding: 20px 40px 60px 60px;
	background: var(--etn-surface, #fff);
	overflow: hidden;
	border-radius: 8px;
	margin-bottom: 40px;

	@media screen and ( max-width: 768px ) {
		padding: 40px 20px 60px 20px;
		margin-bottom: 20px;
	}
	.about-content-wrapper {
		display: flex;
		align-items: center;
		justify-content: space-between;
		gap: 30px;

		@media screen and ( max-width: 768px ) {
			flex-direction: column;
			text-align: center;
		}
	}

	.about-content {
		flex-basis: 60%;
		@media screen and ( max-width: 768px ) {
			order: 2;
		}
	}
	.about-top-right-shape {
		position: absolute;
		top: 0;
		left: 0;
		z-index: 1;
		@media screen and ( max-width: 768px ) {
			display: none;
		}
	}

	.about-image-u-shape {
		position: absolute;
		top: 20px;
		right: 155px;
		z-index: 1;
		@media screen and ( max-width: 768px ) {
			display: none;
		}
	}

	.about-bottom-shape {
		position: absolute;
		bottom: -6px;
		right: 0px;
		@media screen and ( max-width: 768px ) {
			display: none;
		}
	}

	.about-image {
		border-radius: 8px;
		flex-basis: 40%;
		position: relative;

		@media screen and ( max-width: 768px ) {
			width: 100%;
			margin-top: 30px;
			order: 1;
		}
		img {
			width: 100%;
			height: auto;
			border-radius: 8px;
		}
	}

	h3 {
		font-size: 28px;
		font-weight: bold;
		margin-bottom: 20px;
		color: var(--etn-text, #111827);
		@media screen and ( max-width: 768px ) {
			font-size: 24px;
		}
	}

	p {
		font-size: 16px;
		color: var(--etn-text-secondary, #595959);
		line-height: 1.6;
		margin-bottom: 16px;
	}
`,g=a.A.div`
	padding: 20px 40px 60px 60px;
	background: var(--etn-surface, #fff);
	overflow: hidden;
	border-radius: 8px;
	margin-bottom: 40px;

	@media screen and ( max-width: 768px ) {
		padding: 40px 20px 60px 20px;
		margin-bottom: 20px;
	}
	h3 {
		font-size: 28px;
		font-weight: bold;
		margin-bottom: 20px;
		color: var(--etn-text, #111827);
	}
`,x=a.A.div`
	display: flex;
	align-items: center;
	justify-content: space-between;
	background: var(--etn-surface, #ffffff);
	border-radius: 12px;
	gap: 40px;
	min-height: 280px;
	padding-inline: 50px 80px;
	background-image: url( ${d} );
	background-repeat: no-repeat;
	background-position: right;

	@media screen and ( max-width: 992px ) {
		flex-direction: column;
		padding-inline: 30px;
		background-position: 95% 100%;
		align-items: flex-start;
		min-height: 300px;
		background-size: cover;
		padding-block: 20px 35px;
		gap: 20px;
	}

	@media screen and ( max-width: 768px ) {
		flex-direction: column;
		padding-inline: 20px;
		background-position: bottom right;
		align-items: flex-start;
		background-size: cover;
		padding-block: 20px 35px;
		gap: 20px;
	}
`,h=a.A.div`
	flex: 2;

	h2 {
		font-size: 26px;
		font-weight: 500;
		color: var(--etn-text, #212327);
		margin: 0px;
		margin-bottom: 12px;
	}

	p {
		color: var(--etn-text-secondary, #41454f);
		margin-bottom: 20px;
		font-size: 16px;
		line-height: 22px;
		margin: 0px;
		margin-bottom: 32px;
	}
`,w=a.A.div`
	flex: 1;
	max-width: 400px;
	width: 100%;

	.ant-carousel .slick-dots-bottom {
		bottom: -30px;

		li {
			height: 12px;
			width: 12px;
			border-radius: 100%;
			border: 1.5px solid var(--etn-border-subtle, #00000033);
			button {
				width: 12px;
				height: 12px;
				border-radius: 100%;
				background: #00000033;
			}
			&.slick-active {
				&::after {
					background: #00000033;
					opacity: 1;
					width: 100%;
					height: 100%;
					border-radius: 100%;
				}
			}
		}
	}

	@media screen and ( max-width: 992px ) {
		max-width: 100%;
	}
`,v=a.A.div`
	border-radius: 12px;
	padding: 20px;
	min-height: 160px;
	border: 1px solid var(--etn-border, #c3c5cb);
`,f=a.A.p`
	font-size: 16px;
	line-height: 22px;
	color: var(--etn-text-secondary, #41454f);
	margin-bottom: 20px;
`,b=a.A.div`
	display: flex;
	justify-content: flex-start;
	align-items: center;
	gap: 12px;

	img {
		width: 40px;
		height: 40px;
		border-radius: 50%;
		border: 1px solid var(--etn-border, #c3c5cb);
	}
`,y=a.A.span`
	font-weight: 500;
	color: var(--etn-text, #333);
`,_=a.A.div`
	display: flex;
	gap: 2px;
	flex-direction: column;
`,E="#2f82ff",k="#1a6fe0",A="#ebf3ff",z="#0f172a",L=a.A.h3`
	font-size: 28px;
	font-weight: 700;
	color: var(--etn-text, #111827);
	margin: 40px 0 16px !important;
`,S=a.A.div`
	background: var(--etn-surface, #ffffff);
	border-radius: 8px;
	padding: 40px 60px;
	margin-bottom: 40px;
	overflow: hidden;

	@media screen and ( max-width: 1024px ) {
		padding: 50px 40px;
	}

	@media screen and ( max-width: 768px ) {
		padding: 40px 20px;
		margin-bottom: 20px;
	}
`,$=(0,a.A)(l.A)`
	@media screen and ( max-width: 768px ) {
		flex-direction: column;
	}
`,O=(0,a.A)(l.A)`
	flex: 0 0 520px;
	max-width: 520px;

	@media screen and ( max-width: 1024px ) {
		flex: 1;
		max-width: 100%;
	}
`,N=(0,a.A)(l.A)`
	background: ${A};
	border-radius: 999px;
	padding: 6px 14px;
	width: fit-content;

	.etn-eyebrow-dot {
		width: 7px;
		height: 7px;
		border-radius: 50%;
		background: ${E};
		flex-shrink: 0;
	}

	.etn-eyebrow-text {
		font-size: 12px;
		font-weight: 600;
		color: ${E};
		line-height: 1.21;
	}
`,C=(0,a.A)(l.A)`
	.etn-saas-title {
		font-size: 32px;
		font-weight: 700;
		color: ${z};
		margin: 0;
		line-height: 1.21;
	}
`,W=(0,a.A)(l.A)`
	background: ${E};
	border-radius: 6px;
	padding: 4px 10px;
	flex-shrink: 0;

	.etn-version-text {
		font-size: 11px;
		font-weight: 700;
		color: #ffffff;
		line-height: 1.21;
	}
`,Y=a.A.div`
	width: 60px;
	height: 4px;
	background: ${E};
	border-radius: 2px;
`,I=a.A.p`
	font-size: 15px;
	font-weight: 400;
	color: var(--etn-text-muted, #64748b);
	line-height: 1.7;
	margin: 0;
`,j=(0,a.A)(l.A)`
	.etn-feature-text {
		font-size: 14px;
		font-weight: 400;
		color: ${z};
		line-height: 1.21;
	}
`,M=(0,a.A)(l.A)`
	width: 28px;
	height: 28px;
	background: ${A};
	border-radius: 8px;
	flex-shrink: 0;

	svg {
		width: 14px;
		height: 14px;
	}
`,R=(0,a.A)(l.A)`
	@media screen and ( max-width: 480px ) {
		flex-direction: column;
		align-items: flex-start;
	}
`,B=(0,a.A)(o.A)`
	box-shadow: none;
	border-radius: 6px;
`,T=(0,a.A)(B)`
	&.ant-btn-variant-solid {
		background-color: ${E};
		border-color: ${E};
	}

	&.ant-btn-variant-solid:not(:disabled):not(.ant-btn-disabled) {
		&:hover,
		&:focus {
			background-color: ${k} !important;
			border-color: ${k} !important;
		}
	}
`,F=(0,a.A)(B)`
	color: ${E};
	border-color: ${E};

	&:not(:disabled):not(.ant-btn-disabled) {
		&:hover,
		&:focus {
			background-color: ${A} !important;
			color: ${k} !important;
			border-color: ${k} !important;
		}
	}
`,P=a.A.div`
	position: relative;
	padding: 20px 40px 60px 60px;
	background: var(--etn-surface, #fff);
	overflow: hidden;
	border-radius: 8px;
	margin-bottom: 40px;

	@media screen and ( max-width: 768px ) {
		padding: 40px 20px 60px 20px;
		margin-bottom: 20px;
	}

	.refer-top-left-shape {
		position: absolute;
		top: 0;
		left: 0;
		z-index: 1;
		@media screen and ( max-width: 768px ) {
			display: none;
		}
	}

	.refer-bottom-right-shape {
		position: absolute;
		bottom: -6px;
		right: 0px;
		@media screen and ( max-width: 768px ) {
			display: none;
		}
	}
`,Q=(0,a.A)(l.A)`
	gap: 40px;
	position: relative;
	z-index: 2;

	@media screen and ( max-width: 900px ) {
		flex-direction: column;
		gap: 24px;
	}
`,D=(0,a.A)(l.A)`
	flex-basis: 52%;

	@media screen and ( max-width: 900px ) {
		order: 2;
	}
`,G=(0,a.A)(l.A)`
	width: fit-content;
	background: #2f82ff;
	border-radius: 999px;
	padding: 6px 14px 6px 10px;

	.etn-refer-badge-text {
		font-size: 13px;
		font-weight: 600;
		color: #ffffff;
		line-height: 1.2;
	}
`,H=a.A.h3`
	font-size: 30px;
	font-weight: 800;
	color: var(--etn-text, #111827);
	margin: 0 0 12px !important;

	@media screen and ( max-width: 768px ) {
		font-size: 22px;
	}
`,U=a.A.p`
	font-size: 16px;
	color: var(--etn-text-secondary, #595959);
	line-height: 1.6;
	margin: 0;
	max-width: 380px;
`,X=(0,a.A)(o.A)`
	box-shadow: none;
	border-radius: 6px;
	width: fit-content;
	font-weight: 700;

	&.ant-btn-variant-solid {
		background-color: #f5b731;
		border-color: #f5b731;
		color: var(--etn-text, #1a202c);
	}

	&.ant-btn-variant-solid:not(:disabled):not(.ant-btn-disabled) {
		&:hover,
		&:focus {
			background-color: #e0a520 !important;
			border-color: #e0a520 !important;
			color: var(--etn-text, #1a202c) !important;
		}
	}
`,V=a.A.div`
	flex-basis: 46%;
	position: relative;

	@media screen and ( max-width: 900px ) {
		order: 1;
		width: 100%;
	}

	img {
		display: block;
		width: 100%;
		height: auto;
	}
`,q=a.A.div`
	flex: 0 0 580px;
	max-width: 580px;
	position: relative;
	border-radius: 24px;
	padding: 20px;

	&::before {
		content: "";
		position: absolute;
		inset: 0;
		border-radius: 24px;
		background: radial-gradient(
			ellipse at center,
			var(--etn-info-bg, #ddeeff) 0%,
			var(--etn-info-bg, #eaf4ff) 35%,
			var(--etn-info-bg, #f0f7ff) 60%,
			transparent 100%
		);
		z-index: 0;
	}

	@media screen and ( max-width: 1200px ) {
		flex: 0 0 420px;
		max-width: 420px;
	}

	@media screen and ( max-width: 1024px ) {
		flex: 1;
		max-width: 100%;
	}

	img {
		width: 100%;
		height: auto;
		border-radius: 16px;
		display: block;
		position: relative;
		z-index: 1;
	}
`;n.d(t,["A8",0,_,"DS",0,I,"Fh",0,O,"Gi",0,V,"HF",0,S,"Ix",0,C,"JO",0,W,"Le",0,U,"MD",0,m,"MN",0,h,"Ng",0,M,"Qe",0,$,"RJ",0,N,"UC",0,f,"UM",0,y,"Up",0,X,"YH",0,g,"_f",0,v,"bZ",0,P,"c0",0,Q,"c5",0,L,"ff",0,c,"gR",0,H,"gV",0,u,"i_",0,F,"nZ",0,Y,"ry",0,D,"su",0,q,"tR",0,j,"uC",0,R,"uc",0,T,"vx",0,G,"wi",0,b,"wn",0,x,"xe",0,w])},56621(e,t,n){var i=n(51609),a=n(86087),o=n(27723),r=n(11883),l=n(75093),s=n(7638),p=n(92911),d=n(67313),c=n(76450),m=n(19575);const{Title:u,Text:g,Link:x}=d.A;n.d(t,["A",0,({name:e,title:t,description:n,status:d,notice:x,icon:h,settings_link:w,demo_link:v,doc_link:f,is_pro:b,upgrade_link:y,upgrade:_,deps:E,invalidatePluginList:k})=>{const[A,z]=(0,a.useState)(!1),L=async t=>{z(!0),await(0,m.A)(e,t),k(),z(!1)},S={fontSize:"16px",padding:"6px 14px"};return(0,i.createElement)(c.vi,null,(0,i.createElement)("div",{className:"etn-plugin-card-header"},h&&(0,i.createElement)("img",{src:h,alt:t,style:{width:"50px",height:"50px"}})),(0,i.createElement)("div",{className:"etn-plugin-card-body"},(0,i.createElement)(u,{level:4,style:{margin:"10px 0",fontSize:"20px"}},t),(0,i.createElement)("div",{className:"etn-card-desc"},(0,i.createElement)("div",{style:{marginBottom:"20px"}},(0,i.createElement)(g,{className:"etn-paragraph"},n.length>92?`${n.slice(0,92)}...`:n)," ",(0,i.createElement)("br",null),x&&(0,i.createElement)(g,{style:{display:"flex",color:"var(--etn-warning, #ff7129)",marginTop:"10px"}},x),(0,i.createElement)("div",{className:"etn-doc-link"},(0,i.createElement)(l._3,{href:f,target:"_blank"},(0,i.createElement)(r.A,null)," ",(0,o.__)("Documentation","wp-event-solution")))))),(0,i.createElement)("div",{className:"etn-card-actions"},"on"==d&&(0,i.createElement)(s.Ay,{variant:s.zB,onClick:()=>{L("install")},target:"_blank",sx:S,loading:A},(0,o.__)("Install","wp-event-solution")),"install"==d&&(0,i.createElement)(s.Ay,{variant:s.zB,onClick:()=>{L("activate")},target:"_blank",sx:S,loading:A},(0,o.__)("Activate","wp-event-solution")),"upgrade"==d&&_&&(0,i.createElement)(s.Ay,{variant:s.zB,href:y,target:"_blank",sx:S,loading:A},(0,o.__)("Download","wp-event-solution")),"activate"==d&&(0,i.createElement)(p.A,{gap:20,wrap:"wrap"},(0,i.createElement)(s.Ay,{variant:s.Vt,onClick:()=>{L("deactivate")},target:"_blank",sx:S,loading:A},(0,o.__)("Deactivate","wp-event-solution")),w&&(0,i.createElement)(s.Ay,{variant:s.Vt,target:"_blank",sx:S,href:w},(0,o.__)("Configure","wp-event-solution")))))}])},76450(e,t,n){var i=n(27154),a=n(69815);a.A.div`
	background-color: var(--etn-bg-page, #f4f6fa);
	padding: 12px 32px;
	min-height: 100vh;

	.addons-area-heading {
		width: 50%;
		margin-bottom: 30px;
		@media ( max-width: 768px ) {
			width: 100%;
		}
	}
`,a.A.div`
	background: var(--etn-surface, #fff);
	border-radius: 8px;
	margin-bottom: 30px;
	padding: 30px;
	@media ( max-width: 768px ) {
		padding: 20px;
	}
	.etn-extension-title {
		font-size: 24px;
		margin: 25px 0;
		padding: 14px 0;
		display: inline-block;
		border-bottom: 2px solid var(--etn-border, #d9d9d9);
		margin-top: 0;
	}
	.ant-tabs-tab {
		font-size: 16px;
		font-weight: 500;
		padding: 16px 30px;
	}
	.ant-tabs-top > .ant-tabs-nav::before {
		border-bottom: 2px solid var(--etn-border, #d9d9d9);
	}
`;const o=a.A.div`
	border-radius: 8px;
	margin: 0;
	min-height: 350px;
	overflow: hidden;
	position: relative;
	border: 1px solid var(--etn-border-subtle, #e6e6e6);
	border-radius: 8px;
	display: flex;
	flex-direction: column;
	justify-content: space-between;

	.etn-plugin-card-header {
		display: flex;
		justify-content: space-between;
		gap: 20px;
		padding: 20px;
		@media ( max-width: 768px ) {
			flex-wrap: wrap;
		}
	}
	.etn-plugin-card-body {
		padding: 0 20px 0px 20px;
	}

	.etn-card-actions {
		padding: 20px;
		background: linear-gradient( 90deg, var(--etn-info-bg, #eff6ff) 0%, var(--etn-primary-bg, #f9f5ff) 100% );
	}

	.etn-card-desc {
		font-size: 14px;
		color: var(--etn-text-muted, #838790);

		.etn-paragraph {
			text-overflow: ellipsis;
			overflow: hidden;
		}
		.etn-doc-link {
			color: var(--etn-primary-text, ${i.VG});
			margin-top: 20px;
			a {
				display: flex;
				gap: 8px;
				font-size: 16px !important;
				font-weight: 600 !important;
				text-decoration: none !important;
			}
		}
		.etn-paragraph {
		}
	}
	.etn-link-button {
		color: var(--etn-primary-text, ${i.VG});
		font-size: 15px;
		font-weight: 600;
		margin-top: 10px;
		text-decoration: underline;
		&:hover {
			text-decoration: underline;
			color: var(--etn-primary-text, ${i.VG});
		}
	}
	@media ( max-width: 768px ) {
		.ant-card .ant-card-body {
			padding: 40px 10px;
		}
	}
	.ant-switch .ant-switch-loading-icon.anticon {
		position: relative;
		top: -2px;
		color: var(--etn-text-secondary, rgba( 0, 0, 0, 0.65 ));
		vertical-align: top;
	}
`;a.A.span`
	font-size: 24px;
	margin-right: 10px;
`,a.A.div`
	position: absolute;
	height: 85px;
	width: 60px;
	transform: rotate( -45deg );
	top: -38px;
	right: -22px;
	background-color: #faad14;
	color: #fff;
	padding: 5px 16px;
	.anticon {
		position: absolute;
		top: 38px;
		left: 7px;
		transform: rotate( 45deg );
	}
`,n.d(t,["vi",0,o])}}]);