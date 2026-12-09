"use strict";(Array.isArray(globalThis.webpackChunkwp_event_solution)?globalThis.webpackChunkwp_event_solution:globalThis.webpackChunkwp_event_solution=[]).push([[3924],{44834(e,t,n){var o=n(51609),a=n(86087),i=n(27723);const l=e=>(0,a.createInterpolateElement)(e,{b:(0,o.createElement)("strong",null)});n.d(t,["D",0,e=>[{key:"claude",name:"Claude",kind:(0,i.__)("Web and desktop app","wp-event-solution"),logo:"claude",match:["claude"],note:(0,i.__)("Works on claude.ai and the Claude desktop app. The Free plan allows one custom connector. On Team and Enterprise, an owner adds it first.","wp-event-solution"),steps:[{text:l((0,i.__)("Open <b>Customize > Connectors</b> in Claude.","wp-event-solution"))},{text:l((0,i.__)("Click <b>+ Add</b>, then <b>Add custom connector</b>. Name it Eventin and paste your URL.","wp-event-solution")),copy:e},{text:l((0,i.__)("Click <b>Continue</b> twice, then <b>Add</b>.","wp-event-solution"))},{text:l((0,i.__)("Click <b>Connect</b>. Log in to your site and choose <b>Allow</b>.","wp-event-solution"))}],link:{text:(0,i.__)("Open Claude connectors","wp-event-solution"),href:"https://claude.ai/customize/connectors"}},{key:"chatgpt",name:"ChatGPT",kind:(0,i.__)("Web and desktop app","wp-event-solution"),logo:"openai",match:["chatgpt","openai"],note:(0,i.__)("Custom MCP servers work on ChatGPT Business, Enterprise and Edu, on the web. On Business, only admins and owners can add one.","wp-event-solution"),steps:[{text:l((0,i.__)("Open <b>Plugins</b> in ChatGPT, click <b>+</b> and choose <b>Add custom MCP server</b>.","wp-event-solution"))},{text:(0,i.__)("Name it Eventin and paste your URL under Connection.","wp-event-solution"),copy:e},{text:l((0,i.__)("Tick <b>I understand and want to continue</b>, then click <b>Create as a plugin</b>.","wp-event-solution"))},{text:l((0,i.__)("When ChatGPT asks you to sign in, log in to your site and choose <b>Allow</b>.","wp-event-solution"))}],link:{text:(0,i.__)("Open ChatGPT plugins","wp-event-solution"),href:"https://chatgpt.com/plugins"}},{key:"claude-code",name:"Claude Code",kind:(0,i.__)("Terminal","wp-event-solution"),logo:"claude",match:["claude code","claude-code"],note:(0,i.__)("Run these in your terminal. Eventin is then ready in every folder you use Claude Code in.","wp-event-solution"),steps:[{text:(0,i.__)("Add Eventin:","wp-event-solution"),copy:`claude mcp add --transport http --scope user eventin '${e}'`,code:!0},{text:l((0,i.__)("Type <b>/mcp</b> in Claude Code, pick eventin and choose <b>Authenticate</b>. Your browser opens the sign-in page.","wp-event-solution"))}]},{key:"cursor",name:"Cursor",kind:(0,i.__)("Code editor","wp-event-solution"),logo:"cursor",match:["cursor"],note:(0,i.__)("One click adds Eventin to Cursor. You can also add it by hand.","wp-event-solution"),steps:[{text:l((0,i.__)("Click <b>Add to Cursor</b> below, then confirm in Cursor.","wp-event-solution"))},{text:l((0,i.__)("Or add this to <b>~/.cursor/mcp.json</b>, save, and restart Cursor:","wp-event-solution")),copy:JSON.stringify({mcpServers:{eventin:{url:e}}}),code:!0},{text:l((0,i.__)("When Cursor asks you to sign in, log in to your site and choose <b>Allow</b>.","wp-event-solution"))}],link:{text:(0,i.__)("Add to Cursor","wp-event-solution"),href:`cursor://anysphere.cursor-deeplink/mcp/install?name=eventin&config=${window.btoa(JSON.stringify({url:e}))}`}},{key:"codex",name:"Codex",kind:(0,i.__)("Terminal","wp-event-solution"),logo:"openai",match:["codex"],note:(0,i.__)("Run these in your terminal.","wp-event-solution"),steps:[{text:l((0,i.__)("Add Eventin. Your browser opens, log in to your site and choose <b>Allow</b>.","wp-event-solution")),copy:`codex mcp add eventin --url '${e}'`,code:!0},{text:(0,i.__)("If the browser did not open, sign in with:","wp-event-solution"),copy:"codex mcp login eventin",code:!0}]},{key:"gemini",name:"Gemini CLI",kind:(0,i.__)("Terminal","wp-event-solution"),logo:"gemini",match:["gemini"],note:(0,i.__)("Run these in your terminal.","wp-event-solution"),steps:[{text:(0,i.__)("Add Eventin:","wp-event-solution"),copy:`gemini mcp add --scope user --transport http eventin '${e}'`,code:!0},{text:l((0,i.__)("Start Gemini and run this. Your browser opens, log in to your site and choose <b>Allow</b>.","wp-event-solution")),copy:"/mcp auth eventin",code:!0}]},{key:"other",name:(0,i.__)("Other app","wp-event-solution"),kind:(0,i.__)("Any MCP app","wp-event-solution"),logo:"mcp",match:[],note:(0,i.__)("Any app that supports MCP with OAuth sign-in can connect.","wp-event-solution"),steps:[{text:(0,i.__)("Find the app's connectors or MCP servers setting and add a new one.","wp-event-solution")},{text:(0,i.__)("Paste your URL.","wp-event-solution"),copy:e},{text:l((0,i.__)("If it asks how to sign in, pick OAuth. Then log in to your site and choose <b>Allow</b>. No API key needed.","wp-event-solution"))}]}],"g",0,(e,t)=>{const n=String(e||"").toLowerCase(),o=t.flatMap(e=>e.match.map(t=>({word:t,key:e.key}))).sort((e,t)=>t.word.length-e.word.length);return o.find(({word:e})=>n.includes(e))?.key||"other"}])},33924(e,t,n){n.r(t),n.d(t,{default:()=>S});var o=n(51609),a=n(86087),i=n(52619),l=n(27723),r=n(77906),s=n(30513),p=n(82654),c=n(50400),d=n(77278),u=n(16370),m=n(84033),h=n(79888),w=n(19549),_=n(47152),v=n(75063),g=n(43960),y=n(16784),b=n(71524),x=n(32099),f=n(64282),k=n(44834),E=n(23412),A=n(62240),C=n(10726),L=n(42501);const P=async e=>{try{return await e()}catch(e){return(0,i.doAction)("eventin_notification",{type:"error",message:e?.message||(0,l.__)("Something went wrong.","wp-event-solution")}),null}},$=({id:e,value:t,code:n=!1,label:i,placeholder:p})=>{const[d,u]=(0,a.useState)(!1),m=d?(0,l.__)("Copied","wp-event-solution"):(0,l.__)("Copy","wp-event-solution"),w=(0,o.createElement)(x.A,{title:m},(0,o.createElement)(c.A,{type:"text",size:"small",icon:d?(0,o.createElement)(r.A,null):(0,o.createElement)(s.A,null),"aria-label":m,disabled:!t,onClick:async()=>{await(async e=>{try{return await window.navigator.clipboard.writeText(e),!0}catch(t){const n=document.activeElement,o=document.createElement("textarea");o.value=e,o.style.position="fixed",o.style.opacity="0",document.body.appendChild(o),o.select();const a=document.execCommand("copy");return o.remove(),n?.focus(),a}})(t)&&(u(!0),setTimeout(()=>u(!1),2e3))}}));return n?(0,o.createElement)(L.JU,null,(0,o.createElement)(h.A.TextArea,{value:t,readOnly:!0,autoSize:!0,"aria-label":i}),w):(0,o.createElement)(h.A,{id:e,readOnly:!0,value:t,"aria-label":i,placeholder:p,suffix:w})},I=({app:e,size:t})=>{const n=E.k[e.logo];return(0,o.createElement)(L.Wh,{style:{width:t,height:t},"aria-hidden":"true"},n?(0,o.createElement)("svg",{viewBox:"0 0 24 24",style:{fill:n.color}},(0,o.createElement)("path",{d:n.path})):(0,o.createElement)(A.A,{width:t,height:t}))},z=({state:e="ok",children:t})=>(0,o.createElement)(L.uk,{state:e},(0,o.createElement)("span",{"aria-hidden":"true"},"ok"===e?"✓":"bad"===e?"×":"!"),t);function S(){const[e,t]=(0,a.useState)(null),[n,r]=(0,a.useState)([]),[s,h]=(0,a.useState)(!1),[x,E]=(0,a.useState)(""),[A,S]=(0,a.useState)(null),T=async()=>{h(!0);const e=await P(()=>f.A.mcp.connections());r(Array.isArray(e?.data)?e.data:[]),h(!1)},M=async()=>{const e=await P(()=>f.A.mcp.status());t(e?.data||{}),e?.data?.enabled?T():r([])};(0,a.useEffect)(()=>{M()},[]);const O=async(e,t)=>{E(e);const n=await P(t);n&&(n.message&&(0,i.doAction)("eventin_notification",{type:"success",message:n.message}),await M()),E("")};if(!e)return(0,o.createElement)(L.ff,{className:"eventin-page-wrapper"},(0,o.createElement)(C.A,null),(0,o.createElement)(v.A,{active:!0,paragraph:{rows:6}}));const R=!!e.enabled,W="active"===e.adapter,N=W&&!!e.server,V=!!e.public_https,G=e.mcp_url||"",D=R&&!!G,B=(0,k.D)(G),Q=B.find(e=>e.key===A),U=e=>B.find(t=>t.key===(0,k.g)(e.client_name,B)),Y="installed"===e.adapter||e.can_install,F=[{title:(0,l.__)("App","wp-event-solution"),key:"app",render:(e,t)=>(0,o.createElement)(L.it,null,(0,o.createElement)(I,{app:U(t),size:28}),t.client_name||U(t).name)},{title:(0,l.__)("Approved by","wp-event-solution"),dataIndex:"user_name",key:"user"},{title:(0,l.__)("Access","wp-event-solution"),key:"access",render:(e,t)=>t.can_change?(0,l.__)("Read and make changes","wp-event-solution"):(0,l.__)("Read only","wp-event-solution")},{title:(0,l.__)("Last used","wp-event-solution"),key:"last",render:(e,t)=>t.last_used_text||(0,l.__)("Not used yet","wp-event-solution")},{title:"",key:"end",align:"right",render:(e,t)=>(0,o.createElement)(c.A,{danger:!0,size:"small",loading:x===t.id,"aria-label":(0,l.sprintf)(/* translators: %s: AI app name */ /* translators: %s: AI app name */
(0,l.__)("End the %s connection","wp-event-solution"),t.client_name||U(t).name),onClick:()=>w.A.confirm({title:(0,l.sprintf)(/* translators: %s: AI app name */ /* translators: %s: AI app name */
(0,l.__)("End the %s connection?","wp-event-solution"),t.client_name||U(t).name),content:(0,l.__)("The app is signed out right away. It can connect again later with a new sign-in.","wp-event-solution"),okText:(0,l.__)("End","wp-event-solution"),okButtonProps:{danger:!0},centered:!0,onOk:()=>(async e=>{E(e),await P(()=>f.A.mcp.endConnection(e))&&await T(),E("")})(t.id)})},(0,l.__)("End","wp-event-solution"))}];return(0,o.createElement)(L.ff,{className:"eventin-page-wrapper"},(0,o.createElement)(C.A,null),(0,o.createElement)(d.A,{title:(0,l.__)("Let AI apps use Eventin","wp-event-solution"),extra:e.wordpress_ok&&(0,o.createElement)(g.A,{checked:R,loading:"switch"===x,"aria-label":(0,l.__)("Let AI apps use Eventin","wp-event-solution"),onChange:e=>O("switch",()=>f.A.mcp.toggle(e))})},(0,o.createElement)(L.iz,null,(0,o.createElement)("p",null,(0,l.__)("Let AI apps like Claude and ChatGPT read and manage your events, tickets, attendees and speakers. Each app can only do what the person who approved it can do.","wp-event-solution")),!e.wordpress_ok&&(0,o.createElement)(p.A,{type:"warning",showIcon:!0,message:(0,l.__)("AI apps need WordPress 6.9 or newer.","wp-event-solution")}),(0,o.createElement)(L.eS,{disabled:!R},(0,o.createElement)(L.sR,null,!W&&(0,o.createElement)(z,{state:"warn"},(0,l.__)("MCP Adapter missing","wp-event-solution")),R&&W&&!N&&(0,o.createElement)(z,{state:"bad"},(0,l.__)("Server didn't start","wp-event-solution")),W&&(N||!R)&&(0,o.createElement)(z,null,(0,l.__)("MCP Adapter active","wp-event-solution")),(0,o.createElement)(z,{state:V?"ok":"warn"},V?(0,l.__)("Public https site","wp-event-solution"):(0,l.__)("Site needs https","wp-event-solution"))),!W&&(0,o.createElement)(p.A,{type:"info",showIcon:!0,message:(0,l.__)("AI apps need the free MCP Adapter plugin.","wp-event-solution"),description:Y?(0,l.__)("Eventin installs it from wordpress.org and turns it on.","wp-event-solution"):(0,l.__)("Ask a site administrator to install the MCP Adapter plugin.","wp-event-solution"),action:Y&&(0,o.createElement)(c.A,{type:"primary",loading:"adapter"===x,onClick:()=>O("adapter",()=>f.A.mcp.addAdapter())},"installed"===e.adapter?(0,l.__)("Activate","wp-event-solution"):(0,l.__)("Install and activate","wp-event-solution"))}),R&&W&&!N&&(0,o.createElement)(p.A,{type:"error",showIcon:!0,message:(0,l.__)("The MCP Adapter is on, but AI apps can't connect yet.","wp-event-solution"),description:(0,l.__)("Another plugin may have loaded an older copy of the adapter. Your site's error log says why.","wp-event-solution")}),!V&&(0,o.createElement)(p.A,{type:"warning",showIcon:!0,message:(0,l.__)("AI apps connect from the internet. Sign-in only finishes on a public site that starts with https.","wp-event-solution")}),(0,o.createElement)(L.RP,null,(0,o.createElement)("label",{htmlFor:"etn-mcp-url"},(0,l.__)("Your server URL","wp-event-solution")),(0,o.createElement)($,{id:"etn-mcp-url",value:G,label:(0,l.__)("Eventin MCP URL","wp-event-solution"),placeholder:(0,l.__)("Shows here once AI apps are on and the MCP Adapter is active","wp-event-solution")}))))),(0,o.createElement)(L.eS,{disabled:!D},(0,o.createElement)("div",null,(0,o.createElement)("h3",null,(0,l.__)("Choose your AI app","wp-event-solution")),(0,o.createElement)(L.Ck,null,(0,l.__)("Pick the app you use to see its steps. Apps sign in with your WordPress login, so you never share a password or API key.","wp-event-solution"))),(0,o.createElement)(_.A,{gutter:[16,16]},B.map(e=>{const t=(a=e.key,n.filter(e=>U(e).key===a).length);var a;return(0,o.createElement)(u.A,{key:e.key,xs:12,md:8,xl:6,xxl:4},(0,o.createElement)(L.SV,{className:"etn-mcp-app",role:"button",tabIndex:D?0:-1,"aria-disabled":!D,onClick:()=>D&&S(e.key),onKeyDown:t=>{!D||"Enter"!==t.key&&" "!==t.key||(t.preventDefault(),S(e.key))}},(0,o.createElement)(I,{app:e,size:40}),(0,o.createElement)("span",null,(0,o.createElement)("span",{className:"etn-mcp-app__name"},e.name),(0,o.createElement)("span",{className:"etn-mcp-app__kind"},e.kind)),(0,o.createElement)(b.A,{color:t?"success":"default",bordered:!1},t?(0,l.sprintf)(/* translators: %d: number of connected apps */ /* translators: %d: number of connected apps */
(0,l._n)("%d connected","%d connected",t,"wp-event-solution"),t):(0,l.__)("Set up","wp-event-solution"))))}))),(0,o.createElement)(L.eS,{disabled:!R},(0,o.createElement)("div",null,(0,o.createElement)("h3",null,(0,l.__)("Connected apps","wp-event-solution")),(0,o.createElement)(L.Ck,null,(0,l.__)("Ending a connection signs that app out right away. It can connect again later with a new sign-in.","wp-event-solution"))),(0,o.createElement)(y.A,{rowKey:"id",columns:F,dataSource:n,loading:s,pagination:!1,scroll:{x:640},locale:{emptyText:(0,l.__)("No app is connected yet. Pick an app above to start.","wp-event-solution")}})),(0,o.createElement)(m.A,{title:Q?(0,l.sprintf)(/* translators: %s: AI app name */ /* translators: %s: AI app name */
(0,l.__)("Connect %s","wp-event-solution"),Q.name):"",open:!!Q,onClose:()=>S(null),width:480,zIndex:999999,destroyOnHidden:!0,footer:Q?.link&&(0,o.createElement)(c.A,{type:"primary",href:Q.link.href,target:"_blank",rel:"noopener noreferrer"},Q.link.text)},Q&&(0,o.createElement)(o.Fragment,null,(0,o.createElement)(L.L7,null,(0,o.createElement)(I,{app:Q,size:32}),Q.note),(0,o.createElement)(L.gj,null,Q.steps.map((e,t)=>(0,o.createElement)("li",{key:t},(0,o.createElement)("p",null,e.text),e.copy&&(0,o.createElement)($,{value:e.copy,code:e.code,label:(0,l.__)("Text to copy","wp-event-solution")}))),(0,o.createElement)("li",null,(0,o.createElement)("p",null,(0,l.__)("Check it works. Ask your AI app:","wp-event-solution")),(0,o.createElement)(L.LQ,null,(0,l.__)("“What events do I have this month?”","wp-event-solution")))))))}},23412(e,t,n){n.d(t,["k",0,{claude:{color:"#D97757",path:"m4.7144 15.9555 4.7174-2.6471.079-.2307-.079-.1275h-.2307l-.7893-.0486-2.6956-.0729-2.3375-.0971-2.2646-.1214-.5707-.1215-.5343-.7042.0546-.3522.4797-.3218.686.0608 1.5179.1032 2.2767.1578 1.6514.0972 2.4468.255h.3886l.0546-.1579-.1336-.0971-.1032-.0972L6.973 9.8356l-2.55-1.6879-1.3356-.9714-.7225-.4918-.3643-.4614-.1578-1.0078.6557-.7225.8803.0607.2246.0607.8925.686 1.9064 1.4754 2.4893 1.8336.3643.3035.1457-.1032.0182-.0728-.164-.2733-1.3539-2.4467-1.445-2.4893-.6435-1.032-.17-.6194c-.0607-.255-.1032-.4674-.1032-.7285L6.287.1335 6.6997 0l.9957.1336.419.3642.6192 1.4147 1.0018 2.2282 1.5543 3.0296.4553.8985.2429.8318.091.255h.1579v-.1457l.1275-1.706.2368-2.0947.2307-2.6957.0789-.7589.3764-.9107.7468-.4918.5828.2793.4797.686-.0668.4433-.2853 1.8517-.5586 2.9021-.3643 1.9429h.2125l.2429-.2429.9835-1.3053 1.6514-2.0643.7286-.8196.85-.9046.5464-.4311h1.0321l.759 1.1293-.34 1.1657-1.0625 1.3478-.8804 1.1414-1.2628 1.7-.7893 1.36.0729.1093.1882-.0183 2.8535-.607 1.5421-.2794 1.8396-.3157.8318.3886.091.3946-.3278.8075-1.967.4857-2.3072.4614-3.4364.8136-.0425.0304.0486.0607 1.5482.1457.6618.0364h1.621l3.0175.2247.7892.522.4736.6376-.079.4857-1.2142.6193-1.6393-.3886-3.825-.9107-1.3113-.3279h-.1822v.1093l1.0929 1.0686 2.0035 1.8092 2.5075 2.3314.1275.5768-.3218.4554-.34-.0486-2.2039-1.6575-.85-.7468-1.9246-1.621h-.1275v.17l.4432.6496 2.3436 3.5214.1214 1.0807-.17.3521-.6071.2125-.6679-.1214-1.3721-1.9246L14.38 17.959l-1.1414-1.9428-.1397.079-.674 7.2552-.3156.3703-.7286.2793-.6071-.4614-.3218-.7468.3218-1.4753.3886-1.9246.3157-1.53.2853-1.9004.17-.6314-.0121-.0425-.1397.0182-1.4328 1.9672-2.1796 2.9446-1.7243 1.8456-.4128.164-.7164-.3704.0667-.6618.4008-.5889 2.386-3.0357 1.4389-1.882.929-1.0868-.0062-.1579h-.0546l-6.3385 4.1164-1.1293.1457-.4857-.4554.0608-.7467.2307-.2429 1.9064-1.3114Z"},openai:{color:"#000000",path:"M22.2819 9.8211a5.9847 5.9847 0 0 0-.5157-4.9108 6.0462 6.0462 0 0 0-6.5098-2.9A6.0651 6.0651 0 0 0 4.9807 4.1818a5.9847 5.9847 0 0 0-3.9977 2.9 6.0462 6.0462 0 0 0 .7427 7.0966 5.98 5.98 0 0 0 .511 4.9107 6.051 6.051 0 0 0 6.5146 2.9001A5.9847 5.9847 0 0 0 13.2599 24a6.0557 6.0557 0 0 0 5.7718-4.2058 5.9894 5.9894 0 0 0 3.9977-2.9001 6.0557 6.0557 0 0 0-.7475-7.0729zm-9.022 12.6081a4.4755 4.4755 0 0 1-2.8764-1.0408l.1419-.0804 4.7783-2.7582a.7948.7948 0 0 0 .3927-.6813v-6.7369l2.02 1.1686a.071.071 0 0 1 .038.052v5.5826a4.504 4.504 0 0 1-4.4945 4.4944zm-9.6607-4.1254a4.4708 4.4708 0 0 1-.5346-3.0137l.142.0852 4.783 2.7582a.7712.7712 0 0 0 .7806 0l5.8428-3.3685v2.3324a.0804.0804 0 0 1-.0332.0615L9.74 19.9502a4.4992 4.4992 0 0 1-6.1408-1.6464zM2.3408 7.8956a4.485 4.485 0 0 1 2.3655-1.9728V11.6a.7664.7664 0 0 0 .3879.6765l5.8144 3.3543-2.0201 1.1685a.0757.0757 0 0 1-.071 0l-4.8303-2.7865A4.504 4.504 0 0 1 2.3408 7.872zm16.5963 3.8558L13.1038 8.364 15.1192 7.2a.0757.0757 0 0 1 .071 0l4.8303 2.7913a4.4944 4.4944 0 0 1-.6765 8.1042v-5.6772a.79.79 0 0 0-.407-.667zm2.0107-3.0231l-.142-.0852-4.7735-2.7818a.7759.7759 0 0 0-.7854 0L9.409 9.2297V6.8974a.0662.0662 0 0 1 .0284-.0615l4.8303-2.7866a4.4992 4.4992 0 0 1 6.6802 4.66zM8.3065 12.863l-2.02-1.1638a.0804.0804 0 0 1-.038-.0567V6.0742a4.4992 4.4992 0 0 1 7.3757-3.4537l-.142.0805L8.704 5.459a.7948.7948 0 0 0-.3927.6813zm1.0976-2.3654l2.602-1.4998 2.6069 1.4998v2.9994l-2.5974 1.4997-2.6067-1.4997Z"},cursor:{color:"#000000",path:"M11.503.131 1.891 5.678a.84.84 0 0 0-.42.726v11.188c0 .3.162.575.42.724l9.609 5.55a1 1 0 0 0 .998 0l9.61-5.55a.84.84 0 0 0 .42-.724V6.404a.84.84 0 0 0-.42-.726L12.497.131a1.01 1.01 0 0 0-.996 0M2.657 6.338h18.55c.263 0 .43.287.297.515L12.23 22.918c-.062.107-.229.064-.229-.06V12.335a.59.59 0 0 0-.295-.51l-9.11-5.257c-.109-.063-.064-.23.061-.23"},gemini:{color:"#8E75B2",path:"M11.04 19.32Q12 21.51 12 24q0-2.49.93-4.68.96-2.19 2.58-3.81t3.81-2.55Q21.51 12 24 12q-2.49 0-4.68-.93a12.3 12.3 0 0 1-3.81-2.58 12.3 12.3 0 0 1-2.58-3.81Q12 2.49 12 0q0 2.49-.96 4.68-.93 2.19-2.55 3.81a12.3 12.3 0 0 1-3.81 2.58Q2.49 12 0 12q2.49 0 4.68.96 2.19.93 3.81 2.55t2.55 3.81"}}])},62240(e,t,n){n.d(t,{A:()=>a});var o=n(51609);function a({width:e=24,height:t=24}){return(0,o.createElement)("svg",{width:e,height:t,viewBox:"0 0 134 134",fill:"none",xmlns:"http://www.w3.org/2000/svg","aria-hidden":"true"},(0,o.createElement)("rect",{width:"134",height:"134",rx:"28",fill:"#111111"}),(0,o.createElement)("g",{transform:"translate(13.06 6.39) scale(0.58)"},(0,o.createElement)("path",{d:"M25 97.8528L92.8823 29.9706C102.255 20.598 117.451 20.598 126.823 29.9706V29.9706C136.196 39.3431 136.196 54.5391 126.823 63.9117L75.5581 115.177",stroke:"white",strokeWidth:"12",strokeLinecap:"round"}),(0,o.createElement)("path",{d:"M76.2653 114.47L126.823 63.9117C136.196 54.5391 151.392 54.5391 160.765 63.9117L161.118 64.2652C170.491 73.6378 170.491 88.8338 161.118 98.2063L99.7248 159.6C96.6006 162.724 96.6006 167.789 99.7248 170.913L112.331 183.52",stroke:"white",strokeWidth:"12",strokeLinecap:"round"}),(0,o.createElement)("path",{d:"M109.853 46.9411L59.6482 97.1457C50.2757 106.518 50.2757 121.714 59.6482 131.087V131.087C69.0208 140.459 84.2168 140.459 93.5894 131.087L143.794 80.8822",stroke:"white",strokeWidth:"12",strokeLinecap:"round"})))}},10726(e,t,n){n.d(t,{A:()=>p});var o=n(51609),a=n(56427),i=n(27723),l=n(92911),r=n(18062),s=n(27154);function p(){return(0,o.createElement)(a.Fill,{name:s.PQ},(0,o.createElement)(l.A,{justify:"space-between",align:"center",wrap:"wrap",gap:20},(0,o.createElement)(r.A,{title:(0,i.__)("MCP Server","wp-event-solution")})))}},42501(e,t,n){var o=n(69815);const a="var(--etn-text, #202223)",i="var(--etn-text-secondary, #41454f)",l="var(--etn-text-muted, #6D6D6D)",r="var(--etn-border-subtle, #E5E7EB)",s=`var(--etn-primary-text, ${n(27154).VG})`,p=o.A.div`
	display: flex;
	flex-direction: column;
	gap: 24px;
	padding: 24px 32px 48px;
	background-color: var( --etn-bg-page, #f4f6fa );
	min-height: 100vh;

	@media ( max-width: 768px ) {
		padding: 20px 16px 40px;
	}

	.ant-card {
		background: var( --etn-surface, #fff );
		border-color: ${r};
	}

	.ant-card-head-title,
	.ant-card-head {
		color: ${a};
	}

	h3 {
		margin: 0 0 4px;
		font-size: 16px;
		color: ${a};
	}
`,c=o.A.div`
	display: flex;
	flex-direction: column;
	gap: 16px;

	p {
		margin: 0;
		color: ${l};
	}
`,d=o.A.fieldset`
	display: flex;
	flex-direction: column;
	gap: 16px;
	min-width: 0;
	margin: 0;
	padding: 0;
	border: 0;

	&:disabled {
		opacity: 0.55;
	}

	&:disabled .etn-mcp-app {
		cursor: not-allowed;
		pointer-events: none;
	}
`,u=o.A.p`
	margin: 0 0 6px;
	color: ${l};
`,m=o.A.div`
	display: flex;
	flex-wrap: wrap;
	gap: 10px 24px;
`,h={ok:"var(--etn-success, #16a34a)",warn:"var(--etn-warning, #d97706)",bad:"var(--etn-danger, #e5484d)"},w=o.A.span`
	display: flex;
	align-items: center;
	gap: 8px;
	color: ${i};

	> span {
		display: grid;
		place-items: center;
		width: 20px;
		height: 20px;
		font-size: 12px;
		font-weight: 700;
		color: #fff;
		background: ${({state:e})=>h[e]||h.ok};
		border-radius: 50%;
	}
`,_=o.A.div`
	padding-top: 16px;
	border-top: 1px solid ${r};

	label {
		display: block;
		margin-bottom: 6px;
		font-weight: 600;
		color: ${a};
	}
`,v=o.A.div`
	display: flex;
	flex-direction: column;
	align-items: flex-start;
	gap: 10px;
	height: 100%;
	padding: 16px;
	border: 1px solid ${r};
	border-radius: 12px;
	background: var( --etn-surface, #fff );
	cursor: pointer;
	transition: border-color 0.2s ease;

	&:hover {
		border-color: ${s};
	}

	&:focus-visible {
		border-color: ${s};
		outline: 2px solid ${s};
		outline-offset: 2px;
	}

	.etn-mcp-app__name {
		display: block;
		font-size: 15px;
		font-weight: 600;
		color: ${a};
	}

	.etn-mcp-app__kind {
		font-size: 12px;
		color: ${l};
	}
`,g=o.A.span`
	display: inline-grid;
	place-items: center;
	flex: none;
	overflow: hidden;
	background: #fff;
	border: 1px solid ${r};
	border-radius: 8px;

	> svg {
		width: 60%;
		height: 60%;
	}
`,y=o.A.span`
	display: flex;
	align-items: center;
	gap: 10px;
	font-weight: 500;
	color: ${a};
`,b=o.A.div`
	position: relative;

	textarea {
		padding-right: 40px;
		font-family: ui-monospace, Menlo, Consolas, monospace;
		font-size: 12px;
		word-break: break-all;
		resize: none;
	}

	.ant-btn {
		position: absolute;
		top: 6px;
		right: 6px;
	}
`,x=o.A.div`
	display: flex;
	align-items: center;
	gap: 12px;
	margin-bottom: 20px;
	padding: 10px 12px;
	font-size: 13px;
	color: ${l};
	background: var( --etn-bg-subtle, #f1f5f9 );
	border-radius: 6px;
`,f=o.A.ol`
	margin: 0;
	padding: 0;
	list-style: none;
	counter-reset: step;

	li {
		position: relative;
		margin: 0;
		padding: 0 0 20px 40px;
		counter-increment: step;

		&::before {
			content: counter( step );
			position: absolute;
			top: -1px;
			left: 0;
			display: grid;
			place-items: center;
			width: 26px;
			height: 26px;
			font-size: 12px;
			font-weight: 700;
			color: ${s};
			background: var( --etn-surface, #fff );
			border: 2px solid ${s};
			border-radius: 50%;
		}

		&:not( :last-child )::after {
			content: '';
			position: absolute;
			top: 28px;
			bottom: 2px;
			left: 12px;
			width: 2px;
			background: ${r};
		}

		p {
			margin: 2px 0 8px;
			color: ${i};
		}

		strong {
			color: ${a};
		}
	}
`,k=o.A.div`
	padding: 10px 12px;
	font-weight: 600;
	color: ${s};
	background: var( --etn-primary-bg, #f0f5ff );
	border-radius: 4px;
`;n.d(t,["Ck",0,u,"JU",0,b,"L7",0,x,"LQ",0,k,"RP",0,_,"SV",0,v,"Wh",0,g,"eS",0,d,"ff",0,p,"gj",0,f,"it",0,y,"iz",0,c,"sR",0,m,"uk",0,w])}}]);