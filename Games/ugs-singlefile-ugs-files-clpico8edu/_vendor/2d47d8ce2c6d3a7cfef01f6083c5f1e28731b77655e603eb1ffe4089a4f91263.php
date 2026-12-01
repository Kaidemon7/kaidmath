<html>
<head>
<title>PICO-8 Fantasy Console</title>
<meta charset="utf-8"/><meta property="og:image" content="https://www.lexaloffle.com/gfx/p8tv_preview_orul.png"/>
<meta property="og:title"
          content="PICO-8 Fantasy Console"/>
<meta property="og:description"
          content="PICO-8 is a fantasy console for making, sharing and playing tiny games and other computer programs."/>
<meta name="viewport" content="width=device-width">

<script type="text/javascript">
function microAjax(B,A){this.bindFunction=function(E,D){return function(){return E.apply(D,[D])}};this.stateChange=function(D){if(this.request.readyState==4){this.callbackFunction(this.request.responseText)}};this.getRequest=function(){if(window.ActiveXObject){return new ActiveXObject("Microsoft.XMLHTTP")}else{if(window.XMLHttpRequest){return new XMLHttpRequest()}}return false};this.postBody=(arguments[2]||"");this.callbackFunction=A;this.url=B;this.request=this.getRequest();if(this.request){var C=this.request;C.onreadystatechange=this.bindFunction(this.stateChange,this);if(this.postBody!==""){C.open("POST",B,true);C.setRequestHeader("X-Requested-With","XMLHttpRequest");C.setRequestHeader("Content-type","application/x-www-form-urlencoded");C.setRequestHeader("Connection","close")}else{C.open("GET",B,true)}C.send(this.postBody)}};
</script>


<STYLE TYPE="text/css">
<!--

@font-face {
  font-family: 'proggyvec';
  src: url('/proggyvec.woff') format('woff');

}

.banner_div{display:block}
.topmenu_div{display:table}
.lilmenu_div{display:none}
.desktop_div{display:inline}
.mobile_div{display:none}

.avatar{
	border-radius:10%;
	box-shadow: 4px 4px 6px rgba(0.2, 0.0, 0.4, 0.1);
}

.avatar_tiny{
	border-radius:20%;
	box-shadow: 4px 4px 6px rgba(0.2, 0.0, 0.4, 0.1);
}

.scrollable_with_touch{
	max-width:95vw; overflow-x:auto;overflow-y:hidden; -webkit-overflow-scrolling:touch;
}
.info_box {
display:table; float:left; margin-left:8px; margin-right:16px;
margin-top:0px; margin-bottom:16px; text-align:left;
}

.info_box_right_old {display:table; margin-left:16px; margin-right:8px;
margin-top:-10px; margin-bottom:16px; float:right; text-align:left;
}

.info_box_right {
	margin-top:-10px;
}


.info_box h2 {margin-top:-16px;}
h2 {margin-top:0px;}

.info_group {
	display:table; max-width:800px;
	margin-bottom:20px; text-align:left
}

.info_group img{
	min-width:192px;
}

.info_group h2{
	text-decoration: none; 
	color:#fab;
	font-weight: normal;
}


.lexchex{
	padding:8px;
	color:#444;
	font-size:12pt;
}

.lexchex input{
	margin-right:6px;
	height: 24px;
	width: 24px;
	background-color: #eee;
	position:relative;
	top:4px;
}

.pip_form_input{
	background:#222;
	color:#ccc;
}


.form_button{
	padding:6px; padding-left:10px; padding-right:10px; display:table; margin-top:12px;
	border:2px solid;
	border-color:#999;
	border-radius:6px;
	background:#222;
	color:#ccc;
}

.form_button:hover{
	background-color:#fab;
	color:#222;
	cursor:pointer;
}

.form_button_span{
	padding:2px; 
	padding-left:4px; padding-right:4px;
	display:inline;
	border:1px solid;
	border-color:#999;
}

.form_button_span:hover{
	background-color:#fab;
	color:#222;
	cursor:pointer;
}

.edit_tool_button{
	padding:4px; display:table;
	padding-left:8px; padding-right:8px;
	border-radius:1;
	margin-right:4px;
	margin-bottom:2px;
	border:1px solid;
	border-color:#999;
	margin-bottom:8px;
}

.edit_tool_button:hover{
	background-color:#fab;
	color:#222;
	cursor:pointer;
}


.form_tab{
	padding:12px; padding-right:20px; padding-top:8px; padding-bottom:8px; display: table; float:left;
	font-size:14pt; border-radius:0px;
	margin-right:2px;
	color:#ccc;
	background-color:#444;
}

.form_tab:hover{
	background-color:#f8a;
	color:#fff;
	cursor:pointer;
}


zzz_canvas{
				image-rendering: optimizeSpeed;
				image-rendering: -moz-crisp-edges;
				image-rendering: -webkit-optimize-contrast;
				image-rendering: optimize-contrast;
				image-rendering: pixelated;
				-ms-interpolation-mode: nearest-neighbor;
				border: 0px;
				width:512px;
				height:512px;
}

.favlike{
	min-width:160px;
}

.pixel_perfect{
				image-rendering: optimizeSpeed;
				image-rendering: -moz-crisp-edges;
				image-rendering: -webkit-optimize-contrast;
				image-rendering: optimize-contrast;
				image-rendering: pixelated;
				-ms-interpolation-mode: nearest-neighbor;
				border: 0px;
}

.subnav{float:right; max-width:400px; margin-top:10px}					

.snb{
	padding:6px; margin:2px; 
	display:flex;
}

@media screen and (max-width: 800px)
{
	.subnav{float:left; width:100%;}
	.snb{padding:5px;}
}

@media screen and (max-width: 920px) {
    .banner_div{display:none;}
    .topmenu_div{display:none;}
    .lilmenu_div{display:table;}
	.desktop_div{display:none;}
	.mobile_div{display:inline;}
	.info_box{float:left;width:100%; margin:0px;  margin-bottom:10px}
	.info_box_right{float:left; width:100%; margin:0px; margin-bottom:10px}
	
	.favlike{ min-width:10px; }
}
.block {
  text-align: center;
  margin: 20px;
}
.centered {
  display: inline-block;
  vertical-align: middle;
  width: 300px;
}



img{
	max-width: 100%;
	height:auto;
}

body{ 
	font-size:11pt;
	font-family : proggyvec;
	line-height: 1.4;

	color:#ccc;
	background-color:#303030;
	margin:0px;
	padding:0px;
}

code {
	padding:2px;
	margin:2px;
	padding-left:4px;
	padding-right:4px;
	background-color:#ddd;
	color: #222;
}


TD{font-size:11pt;}
p{
	font-size:11pt;
}

pre{
	font-size:11pt;
}

code{
	font-size:11pt;
}

a:hover {
	cursor:pointer;
}

b{color: #ffffff}

.tag {
	float:left;
	display:table;
	text-align:left;
	font-size:8pt;
	margin-right:4px;
	margin-bottom:4px;
	padding:3px;
	padding-left:6px;
	padding-right:6px;
	background-color:#aaa;
	color:#444;
	
	border-radius:2px;
}

.tag:hover
{
	cursor:pointer;
	color:#fff;
	background-color:#f8a;
}


.tagblue {
	font-size:8pt;
	padding:4px;
	padding-left:6px;
	padding-right:6px;
	background-color:#8ad;
	color:#222;
	margin-top:6px;
	display:inline-block;
	border-radius:2px;

}

.tagblue:hover
{
	cursor:pointer;
	color:#fff;
	background-color:#f8a;
}

.bright_hover{
	cursor:pointer;
	opacity: 0.3;
}
.bright_hover:hover{
	opacity: 1.0;
}

.menu_icon_lil {
	display:inline-block;
	padding-top:4px;
	padding-left:2px;
	padding-right:2px;
}

.menu_icon {
	display:inline-block;
	padding-top:4px;
	padding-left:2px;
	padding-right:2px;
}

.menu_icon a{
	display:inline-block;
	opacity:0.5;
}

.menu_icon a:hover{
	opacity:1.0;
	background: #ff80a0;
}

.menu_icon hover{
	opacity:1.0;
	background: #ff80a0;
}

.thread_preview{
	width:100%; 
	min-height:64px;
	margin-top:2px;
	background-color:#444;
}

.stitched {
   padding: 10px;
   padding-left: 20px;
   padding-right: 20px;
   margin: 10px;
   margin-right: 50px;
   background: #f8f8f8;
   color: #404040;
   font-size: 21px;
   font-weight: bold;
   line-height: 0.5em;
   border: 2px dashed #d0e0ff;
   border-radius: 5px;
   box-shadow: 0 0 0 4px #f8f8f8, 2px 1px 6px 4px rgba(5, 5, 0, 0.2);
   font-weight: normal;
}

.social_button{
	opacity:0.5;
}
.social_button:hover{
	opacity:1.0;
}

.support_button{
	padding:8px; 
	background-color:#fab; 
	color:#333; 
	font-size:10pt; 
	display:table;
	opacity:1.0;
}
.support_button:hover{
	background-color:#fab; 
	opacity:1.0;
}




.pinkhover{
	cursor:pointer;
}

.pinkhover:hover{
	background:#fab;
	color:#222;	
}

.pink-hover_t a{
		opacity: 0.5;
}

.pink-hover_t2 a{
		
}
.pink-hover a:hover {
		display: block;
		background: #ff80a0;
		opacity: 1.0;
}
.pink-hover_t a:hover {
		display: block;
		background: #ff80a0;
		opacity: 1.0;
}



.post_title{
	font-size: 9pt;
}

.post_title2{
	font-size: 20pt;
	color : #ffffff;
	margin: 0px;
	margin-bottom: 8px;
	margin-top:0px;
}

@media screen and (max-width: 800px) {
	.post_title2{font-size:16pt};
}

.breadcrumbs{
	margin-left:8px;
	font-size:12px;
	color:#888;
	border-radius:0px;
}

.breadcrumbs a:link {
	color: #ccc;
	
	padding: 4px;
	
	display:inline-block;	
}

.breadcrumbs a:visited {
	color: #ccc;
	background-color: #666;
}

.breadcrumbs a:hover {
	color: #fff;
	background-color: #888;
}



.breadcrumbs2{
	margin-left:8px;
	font-size:12px;
	color:#888;
	border-radius:0px;
}
.breadcrumbs2 a:link {
	color: #999;
	padding: 4px;
	padding-left: 8px;
	padding-right: 8px;
	display:inline-block;	
}
.breadcrumbs2 a:visited {
	color: #999;
}
.breadcrumbs2 a:hover {
	color: #fab;
}



.post_title3{
	font-size: 12pt;	
	font-weight : bold;
	color : #ff3070;
}

.blog_title2{
	font-size: 20pt;
	color : #ff3070;
}
.blog_title{
	font-size: 16pt;
	color : #202020;
	
}
.blog_num_comments{
	font-size: 14pt;
	color : #303030;
	font-weight : bold;
}
.user_title{
	font-size: 12pt;
	color : #ffe0d0;
}

h1{color:#ffffff;font-size:22pt;padding-top:8px}
h2{color:#ffffff;font-size:18pt;padding-top:16px}
h3{color:#f7a; font-size:14pt;padding-top:8px}
h4{color:#f7a; font-size:12pt;padding-top:6px; font-weight:bold}


A:link { 
	text-decoration: none;
	color: #fff;
}

A:visited { 
	text-decoration: none;
	color: #fff;
}

p A:link { 
	zzz_text-decoration: underline;
	color:#fbc;
}
p A:hover{
	color:#f0f;
}
p A:visited {
	zzz_text-decoration: underline;
	color:#fbc;
}
p A:visited:hover { 
	color:#fff;
}

.link_with_image_unused{
	background-image:url("/gfx/ext_link.png");
	background-repeat: no-repeat;
    background-position: right;
    padding-right:20px;color:#fff;
}



A:hover {
	text-decoration: none;
	color: #fff;
}
A:active { 
	text-decoration: none;
	color: #ffffff
}

.navstring a {
	color: #808080;
	font-weight : bold;
}
.navstring a:hover {
	color: #faa;
	font-weight : bold;
}
.navstring{
	color: #c0c0c0;
	font-weight : bold;
}



.linkydiv{
  display: block;
  text-align: center;
  vertical-align: middle;
  margin: 0px;
   background-color : #ff80a0;
}

.linkydiv:hover {
  background-color : #ff80a0;
  color: #ffffff;
}

.cartfile{
	float:left;
	width:160px;
	height:200px;
	margin: 4px;
	padding: 4px;
	text-align: center;
}

.cartlabel{
	background:#333;
	width:124;
	
	padding:2px;
	margin-top:8px;
	padding-top:4px;
	padding-bottom:4px;
	font-size:10px;
}

.cartlabelbig{
	background:#333;
	width:252;

	padding-top:14px;
	padding-bottom:14px;
	margin-top:16px;
	font-size:16px;
}



.linkybutton {
  float: left;
  font-size: 14px;
  color: #808080;
  display: table-cell;
  text-align: center;
  vertical-align: middle;
  padding-top: 10px;
  padding-bottom: 10px;
  padding-left: 12px;
  padding-right: 12px;
  margin: 0px;
  height: 16px;
}


@media screen and (max-width: 800px) {
	.linkybutton{
		float:none;
		display:flex;
		padding:12px;
		
		align-text: left;
		margin-left:50px;
		font-size:11pt;
	}
}

.linkbutton.img img{
	display:inline-block; 
	vertical-align:middle;

}

.linkybutton:hover {
  background-color : #ff80a0;
  color: #ffffff;
}

.linkybutton_lil0 {
  float:left;
  background-color : #444;
  padding: 6px;
  color: #444;
  font-size: 14px;
  height:24px;
  vertical-align:center;
  display:inline-table;
  margin:2px;
}

.linkybutton_lil {
  float:left;
  background-color : #555;
  padding: 8px;
  color: #aaa;
  font-size: 14px;
  height:20px;
  vertical-align:center;
  display:inline-table;
  margin:2px;
}

.linkybutton_lil:hover {
  background-color : #ff80a0;
  color: #ffffff;
}

.pinkbutton{
	background:#505050;
	padding:6px;
}

.pinkbutton:hover {
  background-color : #808080;
}


.pbutton{
	padding: 0px;
	margin: 0px;	
	background-color : #505050;
	color : #a0a0a0;
}

.pbutton:hover{
	background-color : #707070;
}


.logininput {
  font-size: 12px;
  color: #000000;
  line-height: 14px;
  border: 0;
  margin: 2px;
  padding: 2px;
  background-color : #ccc;
  height: 30px;
}
.logininput:hover {
  background-color : #ff80a0;
}

.logininput2 {
  font-size: 12px;
  color: #fff;
	border-width: 1px;
	border-style: solid;
  border-color:#fff;
	border-radius:3px;
  margin: 4px;
  padding: 8px;
  padding-left:16px; padding-right:16px;
  background-color : #333;
  height: 32px;
  cursor:pointer;
}
.logininput2:hover {
  background-color : #ff80a0;
}

input {
	background-color:#ffffe0;
	color:#202020;
	border-width: 1px;
	border-style: solid;
	border-color: #999999;
	font-size: 12pt;
	color: #404040;
}


.lexinput_search {
background-color:#999;
color:#202020;
font-size: 10pt;
color: #111;
height:20px;
margin-right: 8px;
}

.lexinput {
background-color:#ffffe0;
color:#202020;
border-width: 1px;
border-style: solid;
border-color: #999999;
font-size: 12pt;
color: #404040;
height:32px;
margin-left:8px;
}

.result_msg {
	color:#888;
}


#login_button {
  width: 48px;
  height: 16px;
  margin: 0;
  padding: 0;
  border: 0;
  background: transparent url(img/login_button.png) no-repeat center top;
  text-indent: -1000em;
}
#signup_button {
  width: 48px;
  height: 16px;
  margin: 0;
  padding: 0;
  border: 0;
  background: transparent url(img/signup_button.png) no-repeat center top;
  text-indent: -1000em;
}
-->
</STYLE>

<script>
		var current_time="2026-11-30 04:36:15";
		var s_uid=0;	
	
function $(name)
{
	return document.getElementById(name);
}

// globals

var p_page = 1;
var p_sub = 0;
var p_cat = 0;
var p_pid = 0;
var p_mode = 0;
var search_url_base = "";
var tag_url_base = "";
var pip_form_data = {};
var touch_detected = false;
var undefined = "undefined"; // :/
var current_playing_cart_id = -1;


function microAjax(B,A){this.bindFunction=function(E,D){return function(){return E.apply(D,[D])}};this.stateChange=function(D){if(this.request.readyState==4){this.callbackFunction(this.request.responseText)}};this.getRequest=function(){if(window.ActiveXObject){return new ActiveXObject("Microsoft.XMLHTTP")}else{if(window.XMLHttpRequest){return new XMLHttpRequest()}}return false};this.postBody=(arguments[2]||"");this.callbackFunction=A;this.url=B;this.request=this.getRequest();if(this.request){var C=this.request;C.onreadystatechange=this.bindFunction(this.stateChange,this);if(this.postBody!==""){C.open("POST",B,true);C.setRequestHeader("X-Requested-With","XMLHttpRequest");C.setRequestHeader("Content-type","application/x-www-form-urlencoded");C.setRequestHeader("Connection","close")}else{C.open("GET",B,true)}C.send(this.postBody)}};

// from: https://plainjs.com/javascript/ajax/send-ajax-get-and-post-requests-47/
function post_ajax(url, data, success) {
    var params = typeof data == 'string' ? data : Object.keys(data).map(
            function(k){ return encodeURIComponent(k) + '=' + encodeURIComponent(data[k]) }
        ).join('&');

    var xhr = window.XMLHttpRequest ? new XMLHttpRequest() : new ActiveXObject("Microsoft.XMLHTTP");
    xhr.open('POST', url);
    xhr.onreadystatechange = function() {
        if (xhr.readyState>3 && xhr.status==200) { success(xhr.responseText); }
    };
    xhr.setRequestHeader('X-Requested-With', 'XMLHttpRequest');
    //xhr.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');
 	xhr.setRequestHeader('Content-Type', 'text/plain; charset=UTF-8');
 	
    xhr.send(params);
    return xhr;
}

// in ms.  1000, 20 means 50fps for 1 second. 
function poll_function(duration, interval, func) {
    var start_t = (new Date()).getTime();
    (function p() {
		tt = (new Date).getTime() - start_t;
        if (tt <= duration)  {
			func(tt/duration);
            setTimeout(p, interval);
        }
    })();
}


function insertTextAtCursor(el, text, overwrite)
{
	if (typeof el == "string")
	{
		el_str = el;
		el = document.getElementById(el);
		if (!el){
			console.log("@ could not find element to insert text: "+el_str);
		}
	}
	
	var val = el.value, endIndex, range, doc = el.ownerDocument;
	
	if (overwrite)
	{
		el.focus();
		el.value = text;
		return;
	}
    
    if (typeof el.selectionStart == "number"
		&& typeof el.selectionEnd == "number") 
    {
	  endIndex = el.selectionEnd;
	  el.value = val.slice(0, endIndex) + text + val.slice(endIndex);
	  el.selectionStart = el.selectionEnd = endIndex + text.length;
    } 
    else if (doc.selection != "undefined" && doc.selection.createRange) 
    {
	  el.focus();
	  range = doc.selection.createRange();
	  range.collapse(false);
	  range.text = text;
	  range.select();
    }
   
     
}



function set_enter_to_save(el, save_el)
{
	if (!el) return;
	
	// experimental: only auto-save when value has changed (can tab through unchanged fields)
	var start_val = el.value;
	
	if (!el.installed_enter_to_save) // only install once
	{
		console.log("@installing set_enter_to_save: "+el+", "+save_el);

		el.installed_enter_to_save = true;
		el.addEventListener("keyup",
			function(event){
				//console.log(event.keyCode);
				
				if (event.keyCode == 13)
					 //if (el.value != start_val) // commented --  don't need / confusing.
						save_el.click();
				
			
				//if (event.keyCode == 9) // tab  // commented -- use blur if want to do this
				//	save_el.click();
			}
		);
	
		// also auto-save on tab / click off
	
		// careful not to introduce double sends (hard to get right -- maybe not worth it)
		el.addEventListener("blur",
			function(event){
				var x = event.clientX, y = event.clientY;
				if (typeof x != 'number') return;
				if (typeof y != 'number') return;
				
	  			var el0 = document.elementFromPoint(x, y);
	  			if (!el0 || el0.name != "cancel_button")
				
				//if (el.value != start_val) save_el.click();
				
				save_el.click();
			}
		);
	}
	
}


function toggle_set_button(el_name, post_id, which, sid)
{
	var el = document.getElementsByClassName(el_name);
	var eli = document.getElementsByClassName('i_'+el_name);
	
	if (s_uid == 0)
	{
		window.alert("Please log in first.");
		return;
	}

	// window.alert(el_name);
			
	for(var i = 0; i < eli.length; i++) {
		eli[i].innerHTML = '<center><img src=/gfx/load16.gif width=20 height=20></center>';
	}
	
	microAjax("/bbs/set.php?pid="+post_id+"&sid="+sid+"&which="+which,
	
		function (retdata)
		{
			var el = document.getElementsByClassName(el_name);
			for(var i = 0; i < el.length; i++) {
				el[i].innerHTML = json_parse(retdata)['printable'];
			}
			
			if (which == "tick")
			{
				// location.reload(true); // bleh
			}
		}
	);
}

function hide_save_draft_button()
{
	var el = document.getElementById("save_draft_button");
	if (el) el.style.display = "none";
	var el = document.getElementById("preview_button");
	if (el) el.style.display = "";
	var el = document.getElementById("publish_post_button");
	if (el) el.style.innerHTML = "Publish Changes";
}

function save_attr(val_id, div_id, url, post_save, extract_snippets)
{
	if (extract_snippets)
		url = url+'&extract_snippets=1';
	
	//console.log("@ save_attr("+val_id+", "+div_id+", "+url+")");
	//console.log("  @  extract_snippets: "+extract_snippets);
	
	var el1 = document.getElementById(div_id);
	var el = document.getElementById(val_id);

	if (el)
	{
		//console.log(" @ sending:" + el.value);
		
		value = el.value;
		
		post_ajax(url, el.value,
			function (retdata)
			{
				dat = json_parse(retdata);
				el1.innerHTML = dat['printable'];
				
				// set value field
				if (dat['modified'] && dat['status'] == "ok")
					el.value = dat['modified'];
				//else
				//	console.log("  @ no modified text");
				
				if (post_save)
					post_save();
			}
		);
	}
	else
	{
		// grab value from url (val=) instead of body. e.g. catsub buttons
		microAjax(url, 
			function (retdata)
			{
				el1.innerHTML = json_parse(retdata)['printable'];
			}
		)
	}
	
	//el1.innerHTML = '<img src=/gfx/load16.gif>';
	el1.innerHTML = '<div style="padding:8px"><img src=/gfx/load16.gif></div>';
	
}


function cancel_attr(val_id, div_id, url)
{
	console.log("@ cancel_attr("+val_id+", "+div_id+", "+url);
	
	var el = document.getElementById(val_id);
	if (el)
	{
		var el1 = document.getElementById(div_id);
		el1.innerHTML = '<div style="padding:8px"><img src=/gfx/load16.gif></div>';
		
		microAjax(url,
			function (retdata)
			{
				el1.innerHTML = json_parse(retdata)['printable'];;
			}
		);	
	}
}


function edit_attr(val_id, div_id, save_id, url, has_autosave)
{
	//console.log("@ edit_attr("+val_id+", "+div_id+", "+url+", "+has_autosave);

	var el = document.getElementById(div_id);
	
	if (el)
	{
		//el.innerHTML='<img src=/gfx/load16.gif>';//+el.innerHTML;
		el.innerHTML = '<div style="padding:8px"><img src=/gfx/load16.gif></div>';
		
		microAjax(url,
			function (retdata)
			{
				el.innerHTML = json_parse(retdata)['printable'];
				
				var el2 = document.getElementById(val_id);
				
				if (el2)
				if (has_autosave)
				{
					el2.focus();
					//el2.select();
					var el3 = document.getElementById(save_id);
					set_enter_to_save(el2, el3);
				}
			}
		);
	}
}



// enter data 
function submit_pip_form_data(form)
{
	// for each class=pip_form_input element, add to global pip_form_data

	var els = document.getElementsByClassName('pip_form_input');
	
	console.log("@ submit form: adding "+els.length+" values");
	
	for(var i = 0; i < els.length; i++) {
		el = els[i];
		
		if (el.checked)
		{
			pip_form_data[el.id] = "checked";
		}
		else if (el.value)
		{
			pip_form_data[el.id] = el.value;
		}
		
		console.log("@ set "+el.id+" to "+pip_form_data[el.id]); 
		
		if (el.files && el.files[0])
		{
			console.log("@ file: "+el.files[0].name);

			pip_form_data["uploaded_file"] = JSON.stringify(el.files[0]);
			pip_form_data["uploaded_file_size"] = el.files[0].size;
			pip_form_data["uploaded_name"] = el.files[0].name;
			pip_form_data["uploaded_type"] = el.files[0].type;
		}
	}
}

function reload_pip_form(form, step)
{
	var el = document.getElementById(form);

	console.log("reloading form: "+form+" // step "+step);	
	
	if (el)
	{
		
		var file_size = 0;
		if (pip_form_data.file_contents)
			file_size = pip_form_data.file_contents.length * 6 / 8;

		if (form == "cart_submit" && file_size > 1024*1024) // 1MB for pico-8 / voxatron carts
		{
			window.alert('Sorry, that file is too large. ('+Math.floor(file_size/1024)+'k / 1024k)');
			return;
		}

		if (file_size > 1024*1024*8)
		{
			window.alert('Sorry, that file is too large. ('+Math.floor(file_size/(1024*1024))+'MB / 8MB)');
			return;
		}

		// upload

		stringified_data = JSON.stringify(pip_form_data);

		var el1 = document.getElementById("form_loading_icon");
		if (el1)
			el1.innerHTML='<img src=/gfx/load16.gif>';

		//window.alert('pip_form_data.target_field:'+pip_form_data["target_field"]);
		
		// pass along some context
		post_ajax("/form.php?form="+form+"&step="+step+"&cat="+p_cat+"&sub="+p_sub+"&pid="+
				p_pid+"&page="+p_page+"&mode="+p_mode,
			stringified_data,
			function (retdata)
			{
				el.innerHTML = retdata; // not JSON!
			}
		);
	}
	else
	{
		console.log("@@ could not find form element");
	}
}

function save_open_pip_form_fields()
{
	// click all the save buttons
	var els = document.getElementsByClassName('form_button');
	//for(var i = 0; i < els.length; i++) // invalidates iterator on first save! ha!
	for(var i = els.length-1; i >= 0; i--) 
	{
		var el = els[i];
		suffix = el.id.substr(el.id.length-5);
		if (suffix == "_save")
			el.click();
	}
}

function submit_pip_form(form, step)
{
	// save any open fields
	
	submit_pip_form_data(form);
	reload_pip_form(form, step);
}

function clear_pip_form()
{
	pip_form_data = {};
}


function randomize_cart_id_field()
{
	el = document.getElementById("cart_lid");
	
	c = "bdfghjkmnprstwyz";
	v = "aiueo";

	val = "";
	for (i = 0; i < 5; i++)
	{
		val = val + c.substr(Math.floor(Math.random()*16), 1);
		val = val + v.substr(Math.floor(Math.random()*6), 1);
	}
	
	el.value = val;
}

// https://stackoverflow.com/questions/12710001/how-to-convert-uint8-array-to-base64-encoded-string
function Uint8ToBase64(u8Arr){
  var CHUNK_SIZE = 0x8000; //arbitrary number
  var index = 0;
  var length = u8Arr.length;
  var result = '';
  var slice;
  while (index < length) {
    slice = u8Arr.subarray(index, Math.min(index + CHUNK_SIZE, length)); 
    result += String.fromCharCode.apply(null, slice);
    index += CHUNK_SIZE;
  }
  return btoa(result);
}


function reader_onload(evt)
{
	// evt.target.result is a ArrayBuffer
	
	var bytes = new Uint8Array( evt.target.result );
	pip_form_data["file_contents"] = Uint8ToBase64(bytes);
	
	// show submit button
	var el = document.getElementById("uploaded_button");
	el.style.display = "table";
}

function filechooser_onchange(files)
{
	var file = files[0];
	var reader = new FileReader();
	reader.onload = function(evt) { reader_onload(evt); };
	reader.readAsArrayBuffer(file);
}



function toggle_visible(el)
{
	//console.log("@toggle_visible: "+el);
	
	if (typeof el == 'string')
	{
		el = document.getElementById(el);
	}
	
	if (!el){
		return;
	}
	
	if (el.style.display == "")
	{
		el.style.display="none";
		return false;
		
	}
	else
	{
		
		el.style.display="";
		return true;
	}
}

/*
	show active tab under tab_name, hide others
	assume only one set of tabs on page
*/
function show_tab(tab_name, which, tab_group)
{
	var el;
	
	console.log("toggle tab "+tab_name+"_"+which);
	
	if (!tab_group) tab_group = "form_tab";
	
	var els = document.getElementsByClassName(tab_group);
	
	//console.log("found "+els.length);
	
	for(var i = 0; i < els.length; i++) {
		el = els[i];
		el2 = document.getElementById(el.id+"_content");
		
		if (el.id == tab_name+"_"+which)
		{
			// open tab
			el.style["background-color"] = "#f8a";
			el.style.color="#222";
			if (el2) console.log(" opening "+el2.id);
			if (el2) el2.style.display="block";
		}
		else
		{
			// hide tab
			el.style["background-color"] = "";
			el.style.color="#fff";
			if (el2) console.log(" hiding "+el2.id);
			if (el2) el2.style.display="none";
		}
		
	}
	
	
}


function get_cart_url(lid, cat)
{
	//console.log("@get_cart_url lid:"+lid+" cat:"+cat);
	
	/*
	console.log("@number:  "+Number(lid));
	console.log("@string:  "+String(lid));
	console.log("@equality:"+((Number(lid) == String(lid)) ? "true" : "false"));
	*/
	
	if (Number(lid) == String(lid) && Number(lid) > 0)
	{
		num = Math.floor(lid / 10000);
		url = `/bbs/cposts/`+num+`/`;
		if (cat == 6) return url + `cpost` + lid + `.png`;
		if (cat == 7) return url + lid + `.p8.png`;
		if (cat == 8) return url + lid + `.p64.png`;
	}
	else
	{
		lid = String(lid);
		if (cat == 6) return `/bbs/cposts/`+lid.substr(0,2)+`/`+lid+`.vx.png`;
		if (cat == 7) return `/bbs/cposts/`+lid.substr(0,2)+`/`+lid+`.p8.png`;
		if (cat == 8) return `/bbs/cposts/`+lid.substr(0,2)+`/`+lid+`.p64.png`;
	}
	return '';
}

function element_dismisser(el, event)
{
	var inner = el.childNodes[1];
	if (!inner) return;
	var rect = inner.getBoundingClientRect();
	
	
	if (!el.real_dismiss) 
	{
		//console.log(' @@ element_dismisser: not real click -- return early');
		el.real_dismiss = true; // next time!
		return;
	}
	
	if (rect && rect.bottom > 0)
	if (event.clientX < rect.left || event.clientX > rect.right || 
		event.clientY > rect.bottom || event.clientY < rect.top)
	{
		//console.log(' @@ element_dismisser: dismissing');
		console.log(rect);
		el.style.display="none";
		document.removeEventListener('click', dismisser_func);		
	}

}
var dismisser_func = null;

function install_dismisser(el1)
{ 
	//console.log('@@ installing dismisser');	
	
	// just in case
	document.removeEventListener('click', dismisser_func);
	dismisser_func = 
	function(event){
		element_dismisser(el1, event);
	}
	document.addEventListener('click', dismisser_func);
	el1.real_dismiss = false; // hack -- first click is to open pulldown
}


function install_search_listener(el)
{
	el.addEventListener("keyup",
		function(event){
			if (event.keyCode == 13)
				window.location.hash = "" + search_url_base + el.value;
		}
	);
}

function update_checkout()
{
	var checkboxes = document.getElementsByClassName('checkout_checkbox');
	var items      = document.getElementsByClassName('checkout_item');

	var show_which = "buy";

	if (document.getElementById("buy_p8") && document.getElementById("buy_p8").checked == true) show_which = show_which + "_p8";
	if (document.getElementById("buy_vx") && document.getElementById("buy_vx").checked == true) show_which = show_which + "_vx";
	if (document.getElementById("buy_p64") && document.getElementById("buy_p64").checked == true) show_which = show_which + "_p64";

	console.log("show_which: "+show_which);

	// show only the selected bundle / product
	for (i = 0; i < items.length; i++)
	{
		if (items[i].id == show_which)
			items[i].style.display = "";
		else
			items[i].style.display = "none";
	}

}




		function json_parse(data){
			if (data[0] != '{'){ window.alert('Error // Bad Data Format: ' + data);
			  return {"printable" : "[error]", "status" : "bad_data"};
			} return JSON.parse(data);
		}</script>

	<script>
	
	var cart_info = {};
	
	// from https://github.com/kripken/emscripten/issues/2053
	
	function fullscreenable_canvas(canEl)
	{
		// var canEl = document.getElementById("canvas");

		var reqFuncName = (canEl.mozRequestFullScreen || canEl.webkitRequestFullScreen || {"name": "requestFullScreen"}).name;
		document.addEventListener(reqFuncName.slice(0, -"requestFullScreen".length) + "fullscreenchange", function (evt) {
		if(document.mozFullScreen || document.webkitIsFullScreen || document.fullScreen || document.isFullScreen) {

			var w = canEl.clientWidth;
			var h = canEl.clientHeight;
			var factor = Math.min(screen.width / w, screen.height / h);

			canEl.setAttribute("style", "width: " + Math.round(w * factor) + 
				"px !important; height: " + Math.round(h * factor) + "px !important;");

			}
			else {
				canEl.removeAttribute("style");
			}
		}, false);
		
		// in Firefox full screen must be set to the parent of the canvas to allow resizing the canvas for correct aspect ratio
		if(reqFuncName == "mozRequestFullScreen") {
			canEl[reqFuncName] = function() { 
				this.parentNode[reqFuncName].apply(this.parentNode, arguments);
			};
		}
	}
	
	
	function pip_requestFullscreen( element ) {
	  if ( element.requestFullscreen ) {
		element.requestFullscreen();
	  } else if ( element.mozRequestFullScreen ) {
		element.mozRequestFullScreen();
	  } else if ( element.webkitRequestFullScreen ) {
		element.webkitRequestFullScreen( Element.ALLOW_KEYBOARD_INPUT );
	  }
	}


	window.onload = function() {
		//fullscreenable_canvas();
	}
	
	
	
	</script>

<script>
function validate_signup (form)
{
	if (form.su_agree.checked)
	{
		return true;
	}
	else
	{
		alert ("If you wish to sign up, you need to agree to the Terms of Use")
		return false;
	}
}
</script>
</head><body><div id="body_0">
		<div class=mobile_div>
		<div 
		class = "lilmenu_div"

		style = "
		padding:0px;
		margin:0px;
		top:0px;
		
		width:100%;
		height:128px;
		
		background:url('/gfx/h800_pico8.png') no-repeat center;
		
		-webkit-background-size:cover;
		-moz-background-size:cover;
		-o-background-size:cover;
		background-size:cover;
	">
	
			<a href="/pico-8.php">
			<div style="
				position:absolute;
				top: 0px;
				height:128;
				width:100%;
			">
			</div></a>
			<div style="
			position:relative;
			height:48px;
			top: 76px;
			margin:0px;
		"><div style="float:left; height:48px; display:flex; align-items:center; ">
				
				<a onclick="
					var el = document.getElementById('lil_menu_pulldown');
					toggle_visible(el);
					var el = document.getElementById('account_pulldown');
					el.style.display='none';
			
				">
					<div style="background-color:rgba(0,0,0,0.5); 
					margin-left:8px; padding:12px">
					<img src="/gfx/top_pulldown.png" width=20 height=20>
					
					</div>
				</a>
				
			</div>
		<div style="float:right; margin-right:12px; height:48px; 
			display:flex; align-items:center; 
			background-color:rgba(0,0,0,0.5);
		">
		<script>
			function click_account_pulldown()
			{
				el1 = document.getElementById('account_pulldown');
				if (toggle_visible(el1))
				{
					install_dismisser(el1);
					el2 = document.getElementById('lil_menu_pulldown');
					el2.style.display='none';	
				}
			}
		</script>
		<a onclick="click_account_pulldown();">
		
		<div style="display:flex; align-items:center; 
		height:100%; float:right; 
		">
		
		<div style="
			padding:8px;
			display:flex; align-items:center; 
		">
	Log In &nbsp<img style="margin-left:8px;" src="/gfx/top_drop.png">
		</div>
		</div>
		</a></div></div></div>
	
		<style>
	
			.pdmi{
				display:flex;
				align-items:center;
				padding:4px;
				font-size:12pt;
			};
		</style>
	
	
		<div id="lil_menu_pulldown" 
			   style="
			   		z-index: 400;
			   	   position:absolute;
			   	   
				   display:table;
				   padding-top:20px;
				   padding-bottom:20px;
				   background-color:rgba(0,0,0,0.8);
				   width:100%; display:none"><div style="width:auto;padding:16px"><div class="menu_icon" title="Lexaloffle Games"><a href="/"><img src="/gfx/top_info.png"></a></div><div class="menu_icon" title="PICO-8"><a href="/pico-8.php"><img src="/gfx/p8b_pico8.png"></a></div><div class="menu_icon" title="Voxatron"><a href="/voxatron.php" style="padding-right:4px;padding-left:4px;"><img src="/gfx/p8b_vox.png"></a></div><div class="menu_icon" title="Picotron"><a href="/picotron.php"><img src="/gfx/p8b_picotron.png"></a></div><div class="menu_icon" title="BBS" ><a href="/bbs"><img src="/gfx/bbs_cube.gif" width=40></a></div><div class="menu_icon" title="Superblog"><a href="/bbs/superblog.php"><img src="/gfx/top_blog.png"></a></div></div><a href=/pico-8.php ><div class="linkybutton">PICO-8</div></a><a href=/pico-8.php?page=faq ><div class="linkybutton">FAQ</div></a><a href=/pico-8.php?page=resources ><div class="linkybutton" style="background-color : #a0a0a0; color:#fff">Resources</div></a><a href=/pico-8.php?page=schools ><div class="linkybutton">Schools</div></a><a href=/pico-8.php?page=submit ><div class="linkybutton">Submit</div></a><a href=/bbs/?cat=7 ><div class="linkybutton">Forum</div></a><a href=/bbs/?cat=7&carts_tab=1#mode=carts&sub=2 ><div class="linkybutton">Carts</div></a></div></div>
			<div 
			class = "topmenu_div"
			id = "banner"
			style="
				margin:0px;
				top:0px;
				background-color:#111;
				width:100%;
				height:25vh;
			
				background:url('/gfx/h800_pico8.png') no-repeat center;
				
				-webkit-background-size:cover;
				-moz-background-size:cover;
				-o-background-size:cover;
				background-size:cover;
		">
	<a href="/pico-8.php">
	<div style="
		position:absolute;
		top: 0px;
		height:25vh;
		width:100%;
	">
	</div></a>
	<div 
		class = "topmenu_div"
		id="m"
		style="
		position:relative;
		top: -47.9px; transform: translate(0, 25vh);
		margin:0px;
		background-color:rgba(10,0,20,0.8);
		width:100%;
		height:48px;

	"><div style="float:left; margin-left:0px;"><div class="menu_icon" title="Lexaloffle Games"><a href="/"><img src="/gfx/top_info.png"></a></div><div class="menu_icon" title="PICO-8"><a href="/pico-8.php"><img src="/gfx/p8b_pico8.png"></a></div><div class="menu_icon" title="Voxatron"><a href="/voxatron.php" style="padding-right:4px;padding-left:4px;"><img src="/gfx/p8b_vox.png"></a></div><div class="menu_icon" title="Picotron"><a href="/picotron.php"><img src="/gfx/p8b_picotron.png"></a></div><div class="menu_icon" title="BBS" ><a href="/bbs"><img src="/gfx/bbs_cube.gif" width=40></a></div><div class="menu_icon" title="Superblog"><a href="/bbs/superblog.php"><img src="/gfx/top_blog.png"></a></div><div style="display:inline-block;background-color:#555;width:1px;height:40px;
			margin-left:10px;margin-right:10px"></div><div style="display:inline-block;margin:4px" class="navstring"><a href=/pico-8.php ><div class="linkybutton">PICO-8</div></a><a href=/pico-8.php?page=faq ><div class="linkybutton">FAQ</div></a><a href=/pico-8.php?page=resources ><div class="linkybutton" style="background-color : #a0a0a0; color:#fff">Resources</div></a><a href=/pico-8.php?page=schools ><div class="linkybutton">Schools</div></a><a href=/pico-8.php?page=submit ><div class="linkybutton">Submit</div></a><a href=/bbs/?cat=7 ><div class="linkybutton">Forum</div></a><a href=/bbs/?cat=7&carts_tab=1#mode=carts&sub=2 ><div class="linkybutton">Carts</div></a></div></div>
		<script>
			function click_account_pulldown()
			{
				el1 = document.getElementById('account_pulldown');
				if (toggle_visible(el1))
				{
					install_dismisser(el1);
					el2 = document.getElementById('lil_menu_pulldown');
					el2.style.display='none';	
				}
			}
		</script>
		<a onclick="click_account_pulldown();">
		
		<div style="display:flex; align-items:center; 
		height:100%; float:right; 
		">
		
		<div style="
			padding:8px;
			display:flex; align-items:center; 
		">
	Log In &nbsp<img style="margin-left:8px;" src="/gfx/top_drop.png">
		</div>
		</div>
		</a></div></div><div 
		id = "account_pulldown"
		style="position:relative; left: -28px; float:right;
			width: 240px; height:0px;
			z-index: 400;
			display:none;"
	>
	
	<div 
		id = "account_pulldown_inner"

		style="
		padding:12px; 
		background-color:rgba(0,0,0,0.8);
		width:100%;
		border-width: 1px;
		border-style: solid;
		border-color: #000;

		">
	
		<div style="margin-right:20px">
		
	<form style="margin:8px;" name="loginsubmit" method="post" action="/account.php?page=login">
		<table><tr>
		<td>User:</td><td>
		<INPUT name="user" class="logininput" size=16 ><br>
		</td></tr><tr><td>
		Password:</td><td>
		<INPUT name="pass" type="password" class="logininput" size=16 type=text><br>
		<INPUT type="hidden" name="go" value="/pico-8.php?page=resources">
		</td></tr><tr><td></td><td>
		<input type=submit class="logininput2" style="margin-top:8px" value="LOG IN">
		</td></tr></table>
		
		<br>
		<a href="/account.php?page=new_user" style="color:#fab">New User</a>
		|
		<a href="/account.php" style="color:#fab">Account Help</a>
		
		</td></tr></table>
		</form></div></div></div>
		<div style="max-width:96vw; padding:2vw">

	    <div 
	    id="main_div"
	    style="
	    	max-width:920px;
			min-height:50vh;
			margin:auto;
			display:block;
			padding-top:16px; 
			padding-bottom:16px;
			overflow:hidden;
			"
		>
		<h3> Documentation and Tutorials</h3>


		<div style="display:table">		
			<div style="margin:10px;float:left">
			<center style="color:#eee">
			<a href="https://www.lexaloffle.com/dl/docs/pico-8_manual.html"><img width=240 height=320 src="/gfx/pico8_manual_cover.png">
			<br><br>PICO-8 User Manual: </a><br>
			<a href="https://www.lexaloffle.com/dl/docs/pico-8_manual.txt">txt</a> | <a href="https://www.lexaloffle.com/dl/docs/pico-8_manual.html">html</a>
			| <a href="https://www.lexaloffle.com/dl/docs/pico-8_changelog.txt">changelog</a>
			</center>
			</div>

			<div style="margin:10px;float:left">
			<a href="https://sectordub.itch.io/pico-8-fanzine-1"><img width=224 height=320 src="/gfx/pico8_zine_2.png">
			<br><br><center style="color:#eee">PICO-8 Fanzine (4 issues)</center></a>
			</div>

			<div style="margin:10px;float:left">
			<a href="https://mboffin.itch.io/gamedev-with-pico-8-issue1"><img width=204 height=320 src="/gfx/gamedev_with_pico8_1.png">
			<br><br><center style="color:#eee">Game Development with PICO-8<br>by <a href="https://twitter.com/mboffin">Dylan Bennet</a></center></a>
			</div>
		</div>
	
		<div style="display:table">		

			<div style="margin:10px;float:left">
				<a href="https://nerdyteachers.com/PICO-8/Pico-View/" target=_new>
					<img src="https://www.lexaloffle.com/media/1/april_picoview_coverart_512.png" width=256 height=256>
				</a>

				<br><br><center style="color:#eee">Pico View Zine
				<br><a href="https://twitter.com/castpixel/" target=_new>(cover by @castpixel)</a>
				</center>

			</div>

			<div style="margin:10px;float:left">
				<a href="https://nerdyteachers.com/PICO-8/">
					<img src="https://www.lexaloffle.com/media/1/flat_jay.png" width=128 height=128><br>
					<img src="https://www.lexaloffle.com/media/1/flat_bow.png" width=128 height=128>
				

				<br><br><center style="color:#eee">Nerdy Teachers</center>
				</a>
			</div>

			
		</div>
	
		<div style="display:table">		
			<div style="margin:10px;float:left">
			<a href="https://www.lexaloffle.com/bbs/files/16585/PICO-8_CheatSheet_0111Gm_4k.png"><img width=300 src="https://www.lexaloffle.com/bbs/files/16585/PICO-8_CheatSheet_0111Gm_4k.png">
			</a>
			<br><br><center style="color:#eee">Cheat Sheet by @LightBWK
			<br><a href="https://www.lexaloffle.com/bbs/?tid=28207">[Thread w/ More Versions]</a>
			</center>
			</div>

			<div style="margin:10px;float:left">
			<a href="http://pico-8.wikia.com/wiki/Pico-8_Wikia"><img width=256 src="/gfx/pico8_postcard.png">
			<br><br><center style="color:#eee">Community Wiki</center></a>
			</div>
		</div>
	<div style="display:table">		
			

			<div style="margin:10px;float:left">
			<a href="https://iiviigames.github.io/pico8-api/"><img width=300 src="/gfx/api_cheat.png"></a>
			<br><br><center style="color:#eee">API Cheat Sheet by <a href="https://wh0am1.dev/">neko250</a> / <a href="https://odd.codes/">iiVii</a>
			</center>
			</div>

			<div style="margin:10px;float:left">
			<a href="http://demoman.net/"><img width=300 src="/gfx/demoman.png"></a>
			<br><br><center style="color:#eee">Demo-Man by <a href="https://twitter.com/platformalist">@2DArray</a>
			<br>Interactive PICO-8/gamdev Tutorials
			</center>
			</div>

			<div style="margin:10px;float:left">
			<a href="https://mboffin.itch.io/pico8-educational-toolset"><img width=300 src="/gfx/mboffin_toolset.png"></a>
			<br><br><center style="color:#eee">PICO-8 Educational Toolset by <a href="https://twitter.com/mboffin">@mboffin</a>
			<br>PICO-8 carts that teach<br>basic game development concepts
			</center>
			</div>

	</div>

	<br>
<br><hr>	<h3 id=community> Communities </h3><div style="display:table; max-width:890px;"><div style="margin:8px; display:table; float:left; width:400px"><a href="https://twitter.com/search?q=%23pico8"><div style="color:#fff; display:table;  background-color:#555;
			margin-right:10px;float:left; min-width:120px; text-weight:heavy; padding:8px;">Twitter</div></a><div style="float:left;  padding:8px; color:#999">#pico8</div></div><div style="margin:8px; display:table; float:left; width:400px"><a href="https://twitter.com/search?q=%23tweetcart"><div style="color:#fff; display:table;  background-color:#555;
			margin-right:10px;float:left; min-width:120px; text-weight:heavy; padding:8px;">Tweet Carts</div></a><div style="float:left;  padding:8px; color:#999">Tweet-sized snippets of code</div></div><div style="margin:8px; display:table; float:left; width:400px"><a href="https://www.pouet.net/prodlist.php?platform[]=PICO-8"><div style="color:#fff; display:table;  background-color:#555;
			margin-right:10px;float:left; min-width:120px; text-weight:heavy; padding:8px;">pouet.net</div></a><div style="float:left;  padding:8px; color:#999">Demos made with PICO-8</div></div><div style="margin:8px; display:table; float:left; width:400px"><a href="https://discordapp.com/invite/EwQ86eq"><div style="color:#fff; display:table;  background-color:#555;
			margin-right:10px;float:left; min-width:120px; text-weight:heavy; padding:8px;">Discord</div></a><div style="float:left;  padding:8px; color:#999">Discord Community <a href="/bbs/?tid=4040">[post]</a></div></div><div style="margin:8px; display:table; float:left; width:400px"><a href="https://slofile.com/slack/pico-8"><div style="color:#fff; display:table;  background-color:#555;
			margin-right:10px;float:left; min-width:120px; text-weight:heavy; padding:8px;">Slack</div></a><div style="float:left;  padding:8px; color:#999">Slack Channel <a href="/bbs/?tid=2732">[post]</a></div></div><div style="margin:8px; display:table; float:left; width:400px"><a href="irc://freenode/pico8"><div style="color:#fff; display:table;  background-color:#555;
			margin-right:10px;float:left; min-width:120px; text-weight:heavy; padding:8px;">IRC</div></a><div style="float:left;  padding:8px; color:#999">Chat on freenode</div></div><div style="margin:8px; display:table; float:left; width:400px"><a href="https://itch.io/games/tag-pico-8"><div style="color:#fff; display:table;  background-color:#555;
			margin-right:10px;float:left; min-width:120px; text-weight:heavy; padding:8px;">itch.io</div></a><div style="float:left;  padding:8px; color:#999">PICO-8 carts at itch.io</div></div><div style="margin:8px; display:table; float:left; width:400px"><a href="https://reddit.com/r/pico8"><div style="color:#fff; display:table;  background-color:#555;
			margin-right:10px;float:left; min-width:120px; text-weight:heavy; padding:8px;">Reddit</div></a><div style="float:left;  padding:8px; color:#999">/r/pico8</div></div><div style="margin:8px; display:table; float:left; width:400px"><a href="https://www.lexaloffle.com/bbs/superblog.php?cat=-3&suggest_follows=mastodon"><div style="color:#fff; display:table;  background-color:#555;
			margin-right:10px;float:left; min-width:120px; text-weight:heavy; padding:8px;">Mastodon</div></a><div style="float:left;  padding:8px; color:#999">Mastodon Accounts of BBS Users</div></div><div style="margin:8px; display:table; float:left; width:400px"><a href="https://www.lexaloffle.com/bbs/superblog.php?cat=-3&suggest_follows=patreon"><div style="color:#fff; display:table;  background-color:#555;
			margin-right:10px;float:left; min-width:120px; text-weight:heavy; padding:8px;">Patreon</div></a><div style="float:left;  padding:8px; color:#999">Patreon Accounts of BBS Users</div></div></div><br><br><hr>	<h3 id=community> :: Extra Platforms </h3><p>
	// The following packages and installation guides allow PICO-8 to run on platforms other than the ones directly supported by Lexaloffle.
</p><div style="display:table"><div style="margin:8px; display:table;"><a href="https://github.com/jevonlipsey/pico-ios"><div style="color:#fff; display:table;  background-color:#555;
			margin-right:10px;float:left; min-width:160px; text-weight:heavy; padding:8px;">iOS: Pocket8</div></a><div style="float:left;  padding:8px; color:#999">by jevonlipsey. Also on the iOS <a href="https://apps.apple.com/us/app/pocket8/id6758171942">App Store!</a></div></div><div style="margin:8px; display:table;"><a href="https://github.com/Macs75/pico8-android"><div style="color:#fff; display:table;  background-color:#555;
			margin-right:10px;float:left; min-width:160px; text-weight:heavy; padding:8px;">Android</div></a><div style="float:left;  padding:8px; color:#999">Wrapper by Macs75 / UnmatchedBracket</div></div><div style="margin:8px; display:table;"><a href="https://github.com/XK9274/pico-8-wrapper-miyoo"><div style="color:#fff; display:table;  background-color:#555;
			margin-right:10px;float:left; min-width:160px; text-weight:heavy; padding:8px;">Miyoo Mini</div></a><div style="float:left;  padding:8px; color:#999">Wrapper by XK9274</div></div><div style="margin:8px; display:table;"><a href="https://retrogamecorps.com/2020/11/12/guide-pico-8-on-retro-handhelds/"><div style="color:#fff; display:table;  background-color:#555;
			margin-right:10px;float:left; min-width:160px; text-weight:heavy; padding:8px;">Retro Handhelds</div></a><div style="float:left;  padding:8px; color:#999">A guide by <a href="https://retrogamecorps.com/">retrogamecorps</a></div></div><div style="margin:8px; display:table;"><a href="https://www.youtube.com/watch?v=BxED85l9wvo"><div style="color:#fff; display:table;  background-color:#555;
			margin-right:10px;float:left; min-width:160px; text-weight:heavy; padding:8px;">More Handhelds</div></a><div style="float:left;  padding:8px; color:#999">A (video) guide by retrogamecorps + <a href="http://bit.ly/lazydevs">lazydevs</a></div></div></div><br><hr>	<h3> :: Overview Videos </h3><div style="max-width: 840px; display:table">
	<div style="margin:10px; float:left">
	
	<iframe width="400" height="225" src="https://www.youtube.com/embed/uXveyqOYB5w" frameborder="0" allow="accelerometer; autoplay; encrypted-media; gyroscope; picture-in-picture" allowfullscreen></iframe>
	
	</div>
	<div style="margin:10px; float:left">
	
	<iframe width="400" height="225" src="https://www.youtube.com/embed/K5RXMuH54iw" frameborder="0" allow="accelerometer; autoplay; encrypted-media; gyroscope; picture-in-picture" allowfullscreen></iframe>
	
	</div></div><br><hr>	<h3> :: Tutorial Series </h3><div style="max-width: 840px; display:table; margin-top:-20px">
	<div style="margin:10px; float:left">
	<script type="module" src="https://static.cloudflareinsights.com/beacon.min.js/vce701823e78c4301a35b7e07294d87301792088814092" integrity="sha512-UKNk8GbxkABxKcXYuLkO16EleLGUkcvJWtpSNmExE0Too3ZaFAxTscNWEc1OdAv5/BikHawapSCaiD2XCmp+Bw==" data-cf-beacon='{"version":"2024.11.0","token":"3e8e9951ea3347218ec578605c0d9004","spa":2}' crossorigin="anonymous"></script>
