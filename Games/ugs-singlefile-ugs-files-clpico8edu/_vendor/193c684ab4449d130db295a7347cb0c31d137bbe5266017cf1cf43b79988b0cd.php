<html>
<head>
<title>Lexaloffle Superblog</title>
<meta charset="utf-8"/><meta property="og:title"
          content="Lexaloffle Superblog"/>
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
		var current_time="2026-11-30 04:36:16";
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
		height:64px;
		
		background:url('') no-repeat center;
		
		-webkit-background-size:cover;
		-moz-background-size:cover;
		-o-background-size:cover;
		background-size:cover;
	">
	<div style="
			position:relative;
			height:48px;
			top: 12px;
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
				   width:100%; display:none"><div style="width:auto;padding:16px"><div class="menu_icon" title="Lexaloffle Games"><a href="/"><img src="/gfx/top_info.png"></a></div><div class="menu_icon" title="PICO-8"><a href="/pico-8.php"><img src="/gfx/p8b_pico8.png"></a></div><div class="menu_icon" title="Voxatron"><a href="/voxatron.php" style="padding-right:4px;padding-left:4px;"><img src="/gfx/p8b_vox.png"></a></div><div class="menu_icon" title="Picotron"><a href="/picotron.php"><img src="/gfx/p8b_picotron.png"></a></div><div class="menu_icon" title="BBS" ><a href="/bbs"><img src="/gfx/bbs_cube.gif" width=40></a></div><div class="menu_icon" title="Superblog"><a href="/bbs/superblog.php"><img src="/gfx/top_blog.png"></a></div></div>
			<style type="text/css">
			
				.lilsublink{
					display:inline;
					padding:8px;
					font-size:12pt;
				}

				.hdiv{
					width:100%; height:1px;
					margin-top:10px; margin-bottom:10px;
					background-color:#555;
				}
			</style>
			
			<div class="hdiv"></div>
			
			<a href="/pico-8.php"><div class="pdmi" ><img src="/gfx/p8b_pico8.png">&nbsp PICO-8</div></a>
			
				<div style="margin-left:30px; display:table; padding:10px;">
					<a class="lilsublink" href="/pico-8.php?page=faq">FAQ</a> |
					<a class="lilsublink" href="/pico-8.php?page=resources"  >Resources</a> |
					<a class="lilsublink" href="/bbs?cat=7"  >Forum</a> |
					<a class="lilsublink" href="/bbs?cat=7&sub=2" >Carts</a>
				</div>
			<div class="hdiv"></div>
			
			<a href="/voxatron.php"><div class="pdmi" ><img src="/gfx/p8b_vox.png">&nbsp Voxatron</div></a>
			
				<div style="margin-left:30px; display:table; padding:10px;">
					<a class="lilsublink" href="/voxatron.php?page=faq" >FAQ</a> |
					<a class="lilsublink" href="/voxatron.php?page=dev" >Devmap</a> |
					<a class="lilsublink" href="/bbs?cat=6" >Forum</a> |
					<a class="lilsublink" href="/bbs?cat=6&sub=2" >Carts</a>
				</div>
			<div class="hdiv"></div>
			<table style="width:100%"><tr><td>
			<a href="/bbs/?"><div class="pdmi" ><img src="/gfx/bbs_cube.gif" width=48>&nbsp BBS</div></a>
			</td><td>
			<a href="/bbs/superblog.php"><div class="pdmi" ><img src="/gfx/top_blog.png">&nbsp Blog</div></a>
			</td></tr></table>
			</div></div>
			<div 
			class = "topmenu_div"
			id = "banner"
			style="
				margin:0px;
				top:0px;
				background-color:#111;
				width:100%;
				height:48px;
			
				
				
				-webkit-background-size:cover;
				-moz-background-size:cover;
				-o-background-size:cover;
				background-size:cover;
		"><div 
		class = "topmenu_div"
		id="m"
		style="
		position:relative;
		top: -47.9px; transform: translate(0, 48px);
		margin:0px;
		background-color:rgba(10,0,20,0.8);
		width:100%;
		height:48px;

	"><div style="float:left; margin-left:0px;"><div class="menu_icon" title="Lexaloffle Games"><a href="/"><img src="/gfx/top_info.png"></a></div><div class="menu_icon" title="PICO-8"><a href="/pico-8.php"><img src="/gfx/p8b_pico8.png"></a></div><div class="menu_icon" title="Voxatron"><a href="/voxatron.php" style="padding-right:4px;padding-left:4px;"><img src="/gfx/p8b_vox.png"></a></div><div class="menu_icon" title="Picotron"><a href="/picotron.php"><img src="/gfx/p8b_picotron.png"></a></div><div class="menu_icon" title="BBS" ><a href="/bbs"><img src="/gfx/bbs_cube.gif" width=40></a></div><div class="menu_icon" title="Superblog"><a href="/bbs/superblog.php"><img src="/gfx/top_blog.png"></a></div><div style="display:inline-block;background-color:#555;width:1px;height:40px;
			margin-left:10px;margin-right:10px"></div><div style="display:inline-block;margin:4px" class="navstring"></div></div>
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
		<INPUT type="hidden" name="go" value="/bbs/superblog.php?cat=7">
		</td></tr><tr><td></td><td>
		<input type=submit class="logininput2" style="margin-top:8px" value="LOG IN">
		</td></tr></table>
		
		<br>
		<a href="/account.php?page=new_user" style="color:#fab">New User</a>
		|
		<a href="/account.php" style="color:#fab">Account Help</a>
		
		</td></tr></table>
		</form></div></div></div>
		<div style="max-width:100vw; padding:0vw">

	    <div 
	    id="main_div"
	    style="
	    	max-width:1120px;
			min-height:50vh;
			margin:auto;
			display:block;
			padding-top:16px; 
			padding-bottom:16px;
			overflow:hidden;
			"
		><div style="margin-bottom:20px; display:table; width:100%">

	<div style="display:table; margin-bottom:10px; margin-left:16px; width:1000px; max-width:95vw">
		<div style="float:left; font-size:16pt; margin-right:20px; color:#fab; margin-bottom:8px">
			<br>
			<a href="/bbs">BBS</a> <span style="color:#777"> > </span> Superblog 
		</div>
	</div>
	<div style="color:#aaa; margin-left:16px; display:table; max-width:90vw">
Posts:
	<a href="?" style="color:#ddd; font-size:12pt"><u style="color:#fab; font-size:12pt">All</u></a> | 
	<a href="?following=1" style="color:#ddd; font-size:12pt"><span style="color:#ddd; font-size:12pt">Following</span></a>  &nbsp&nbsp GIFs: <a href="?mode=gifs&cat=7" style="color:#ddd; font-size:12pt"><span style="color:#ddd; font-size:12pt">All</span></a>  | <a href="?mode=gifs&cat=7&postcarts=1" style="color:#ddd; font-size:12pt"><span style="color:#ddd; font-size:12pt">Postcarts</span></a>  &nbsp&nbsp Off-site: <a href="?cat=-3&suggest_follows=Accounts" style="color:#ddd; font-size:12pt"><span style="color:#ddd; font-size:12pt">Accounts</span></a></div></div><div style="width:100%; height:1px; background-color:#555; margin-bottom:10px"></div><div style="display:block; width:100%; max-width:100%;
			padding-bottom:0px;  margin-bottom:0px; margin-bottom:-16px; padding-bottom:0px "><div id=p style="padding:8px; display:block;"><div id=p200074 style="display:flex; 
		min-width:240px; margin-bottom:16px; 
		"><div class="desktop_div"
			style=" margin-right:16px; padding-top:6px; min-width:72px; padding-right:8px; ">
			<center><a href=/bbs/?uid=156559><img class=avatar width=64 height=64 src="/bimg/pi/pi15.png">
			<br>
		</a><div style="min-width:54px; max-width:66px; display:table"></div> 
			</center>
			</div><div style="width:100%;"><div style="display:flex; width:100%; justify-content: space-between;"><div><div style="font-size:32px; color:#ccc;"><a href="/bbs/?tid=160822">A Saga de Bob Bolinha</a></div><div style="display:table;color:#49f;font-size:10pt">
	<a href="/bbs/?uid=156559"><b style="color:#fff;font-size:12pt">Well</b></a>
	 &#8226; <a class="mobile_div" title="2026-11-29 20:55" href="/bbs/?pid=200074#p" style="color:#f8a">2026-11-29</a><a class="desktop_div" title="2026-11-29 20:55" href="/bbs/?pid=200074#p" style="color:#f8a">2026-11-29 20:55</a> &#8226; <div class=breadcrumbs style="display:inline; margin-left:0px; margin-top:4px"><div class=desktop_div><a href="/bbs">BBS</a>></div><a href="/bbs/?cat=7"> PICO-8</a>><a href="/bbs/?cat=7#sub=2"style="color:#fff">Cartridges</a></div></div></div><div style="max-width:64px; margin-left:4px"><div style="display:table; min-width:48px; min-height:48px">
		<div style=" margin:2px; background-color:#444;"><center>
				<div style="padding:8px; padding-left:8px; padding-right:8px;
					background-color:#444; display:table; cursor:pointer;
					"
				onClick="
					el1 = document.getElementById('set_extra_200074');
					if (toggle_visible(el1))
						install_dismisser(el1);
				">
					<img src="/gfx/top_drop.png" style="min-width:12px">
				</div> </center>  
		</div>
	
		</div>
	</div></div>
		<div id="set_extra_200074" style="display:none; float:right; width:288px; position:relative; top:34px; left:34px;
		"  >
		<div style=" padding:8px; background-color:#444;
			position:absolute; width:288px; 
			z-index: 300;
			box-shadow: -14px 14px 16px rgba(0.2, 0.0, 0.4, 0.1);
			"><div style="  margin:2px;">
			<div style="padding:4px; display:flex; background-color:#444;">
	<div style="display:flex; align-items: center; cursor:pointer;"
		class="rate_200074_watch"
		
	
			onclick="window.alert('Please log in first.')">
	<div 
		style="display:table; width:20px; height:20px"
		title=""
		class="i_rate_200074_watch"
	>
			<img src="/gfx/set_watch0.png" width=20 height=20>
		</div></div>
				<div style="margin-left:10px; cursor:pointer"
	onclick="toggle_set_button('rate_200074_watch', 200074, 'watch', 12);">Subscribe to this Thread<br><span style="color:#999;font-size:9pt">
			(Receive email notifications)</span></div>	</div>
		  </div><div style="  margin:2px;">
			<div style="padding:4px; display:flex; background-color:#444;">
	<div style="display:flex; align-items: center; cursor:pointer;"
		class="rate_200074_pinned"
		
	
			onclick="window.alert('Please log in first.')">
	<div 
		style="display:table; width:20px; height:20px"
		title=""
		class="i_rate_200074_pinned"
	>
			<img src="/gfx/set_pinned0.png" width=20 height=20>
		</div></div>
				<div style="margin-left:10px; cursor:pointer"
	onclick="toggle_set_button('rate_200074_pinned', 200074, 'pinned', 10);">Pin To Profile</div>	</div>
		  </div></div></div><br><div style="max-width:880px"><div style="min-height:44px;"><p><div style="display:table; margin:0px; padding:0px"><div id="psagabobbolinha-0" class="playarea_0" 
			style="width:100%;
			"><script>
	// globals
	var p8_is_running = false;
	var p8_script = null;
	var Module = null;
	var codo_textarea = null;
	var menu_buttons_extra_hack = 0;
	var is_voxatron = false;
	var is_picotron = false;


	var p8_current_playing_lid = null;

	function p8_document()
	{
		/*
		if (p8_current_playing_lid)
		{
			var playing_div = document.getElementById("cart_player_"+p8_current_playing_lid);
			if (playing_div)
				return playing_div;
		}
		*/

		return document;
	}


	// Default shell for PICO-8 0.1.12

	// options

	// p8_autoplay true to boot the cartridge automatically after page load when possible
	// if the browser can not create an audio context outside of a user gesture (e.g. on iOS), p8_autoplay has no effect
	var p8_autoplay = false;

	// When pico8_state is defined, PICO-8 will set .is_paused, .sound_volume and .frame_number each frame 
	// (used for determining button icons)
	var pico8_state = [];

	// use to send keypresses 
//	var codo_key_buffer = [];
	var codo_key_buffer = [];
	var p8_keyboard_state = 0; // mode (toggle with shift)

	// When pico8_buttons is defined, PICO-8 reads each int as a bitfield holding that player's button states
	// 0x1 left, 0x2 right, 0x4 up, 0x8 right, 0x10 O, 0x20 X, 0x40 menu
	// (used by p8_update_gamepads)
	var pico8_buttons = [0, 0, 0, 0, 0, 0, 0, 0]; // max 8 players

	// picotron
	var picotron_buttons = []; // max 8 players

	// When pico8_mouse is defined and .length>0, PICO-8 reads the 3 integers as X, Y and a bitfield for buttons: 0x1 LMB, 0x2 RMB
	var pico8_mouse = [];

	// used to display number of detected joysticks
	var pico8_gamepads = {};
	pico8_gamepads.count = 0;

	// When pico8_gpio is defined, reading and writing to gpio pins will read and write to these values
	var pico8_gpio = new Array(128);

	// When pico8_audio_context context is defined, the html shell (this file) is responsible for creating and managing it
	// Otherwise, PICO-8 will create its own one
	var pico8_audio_context;

	

	p8_gfx_dat={
			"p8b_pause1": "data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAAABgAAAAYCAYAAADgdz34AAAAOUlEQVRIx2NgGPbg/8cX/0F46FtAM4vobgHVLRowC6hm0YBbQLFFoxaM4FQ0dHPy0C1Nh26NNugBAAnizNiMfvbGAAAAAElFTkSuQmCC",
"p8b_controls":"data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAAABgAAAAYCAYAAADgdz34AAAAQ0lEQVRIx2NgGAXEgP8fX/ynBaap4XBLhqcF1IyfYWQBrZLz0LEAlzqqxQFVLcAmT3MLqJqTaW7B4CqLaF4fjIIBBwBL/B2vqtPVIwAAAABJRU5ErkJggg==",
"p8b_full":"data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAAABgAAAAYCAYAAADgdz34AAAAN0lEQVRIx2NgGPLg/8cX/2mJ6WcBrUJm4CwgOSgGrQVEB8WoBaMWDGMLhm5OHnql6dCt0YY8AAA9oZm+9Z9xQAAAAABJRU5ErkJggg==",
"p8b_pause0":"data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAAABgAAAAYCAYAAADgdz34AAAAKUlEQVRIx2NgGHbg/8cX/7FhctWNWjBqwagFoxaMWjBqwagF5Fkw5AAAPaGZvsIUtXUAAAAASUVORK5CYII=",
"p8b_sound0":"data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAAABgAAAAYCAYAAADgdz34AAAANklEQVRIx2NgGDHg/8cX/5Hx0LEA3cChYwEugwavBcRG4qgFoxYMZwuGfk4efqXp8KnRBj0AAMz7cLDnG4FeAAAAAElFTkSuQmCC",
"p8b_sound1":"data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAAABgAAAAYCAYAAADgdz34AAAAPUlEQVRIx2NgGDHg/8cX/5Hx0LEA3cChYwEugwhZQLQDqG4BsZFIKMhGLRi1YChbMPRz8vArTYdPjTboAQCSVgpXUWQAMAAAAABJRU5ErkJggg==",
"p8b_close":"data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAAABgAAAAYCAYAAADgdz34AAAAU0lEQVRIx2NkoDFgpJsF/z+++I8iwS9BkuW49A+cBcRaREgf/Swg1SJi1dHfAkIG4EyOOIJy4Cwg1iJCiWDUAvItGLqpaOjm5KFfmg79Gm3ItioAl+mAGVYIZUUAAAAASUVORK5CYII=",

"p8b_cart":'data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAAABgAAAAYCAYAAADgdz34AAAAZ0lEQVR4Ae2dsQrAMAhEa+ie1f//uq79Ajs1OKRyiGDTeuAQAr4cp5lpU5LzEH32ijqPvi2ioaUpgDqTp2BApHbrEs3k6fV5GRSgAD8DmJtsbegaDpb4iz6eAao7q5njHAfo9Lxiii5mqxbMNtaN0wAAABB0RVh0TG9kZVBORwAyMDExMDIyMeNZtsEAAAAASUVORK5CYII=',

"controls_left_panel":"data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAAASwAAAEsCAYAAAB5fY51AAAEI0lEQVR42u3dMU7DQBCG0Tjam9DTcP8jpEmfswS5iHBhAsLxev/hvQY6pGXyZRTQ+nQCAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAHqbHEEtl+vt7hS+fLy/mXHBQqxEi/6aI/AiFW9SnB2BWDkDBAtAsADBAhAsAMECBAtAsAAECxAsAMECECxAsAAEC0CwONJ8tYvrXRAsImK19j0IFsPGSrQQLCJiNV+et7xAT7QQLIaN1dr3ooVgMWysRAvBIipWooVgERUr0UKwiIqVaCFYRMVKtBAsomIlWggWUbESLQSLqFiJFoJFVKxEC8EiKlaihWARFSvRQrDYJSSVfhaCBSBYAIIFCBbAHpoj4Bl/scOGBWDD4lX8iwE2LADBAgQLQLAABAsQLADBAhAsQLAABAtAsADBAhAsAMECBAtAsAAECxAsAMECECxAsAAECxAsAMECECxAsMh1ud7uTsHZVDcZyFo8Yt5sVJ6NyUAaSNEyIymaXwZepIKd4mwoQbAFC0CwAMECECwAwQIEC0CwAAQLECwAwQIQLECwAAQLQLAAwQI4UHME2/10QZq7usyBObBhRQwpmBUb1nADuPbuaUD/p2ezMH+1admwhosVfBcxb2SCJVaIlmAhVoiWYIkVoiVagiVWiJZgiZVYIVqCJVaIlmgJllghWoIlViBagiVWiJZoCZZYIVqCJVYgWoIlViBaggUIlnc0sPELlmghVmIlWKKFWAmWaIFYCZZoIVYIlmghVoIlWiBWgiVaiJVgIVqIlWCJFoiVYIkWYiVYiBZiJViihViJ1XbNEWyL1mMQRYvfvIGJlQ1rmE0LzIoNyyBiDrBhAYIFIFiAYAEIFoBgAYIFIFgAggUIFoBgAQgWIFgAggUgWIBgDc+Nn1D/tdH8YupwgZy5qG4ykKIlVmZDsDjshSlazqQqH7p793Q2CBaAYAGCBSBYAIIFCBaAYAEIFiBYAIIFIFiAYAEIFoBgAYIFIFgAggUIFoBgAQgWIFgAggUgWIBgAQgWwENzBKxZPub9CJ7WjA0LsGFRV+9N5+jNDhsWgGABggUgWACCxW56fgjuA3cEiz9Z/nWwR0iWP8P/YCFYDBstsUKwiIiWWCFYRERLrBAsIqIlVggWEdESKwSLiGiJFYJFRLTECsEiIlpihWARES2xQrCIiJZYIVhEREusECwioiVWCBYx0RIrBIuoaIkVr+YhFHTZtMCGBQgWgGABCBYgWACCBSBYgGABCBaAYAGCBSBYAIIFCBbj2uOR8s6AEbhexgsWYri3SKhKczcXAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAMA2n+e0UMDzh3yTAAAAAElFTkSuQmCC",


"controls_right_panel":"data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAAASwAAAFeCAYAAAA/lyK/AAAKHklEQVR42u3dAZKaWBAGYE3tvfBmMCfDnGzWJLhLHHBGBt7rhu+rSiWbbAk8p3+7UeF0AgAAAAAAAAAAAOAQzpaAzN5vDlOsNwILhJXQSuIfP/YoZMGcxQ9LgLByfAILQGABAgtAYAEILEBgAQgsAIEFCCwAgQUgsACBBSCwAAQWILAABBYst/cL3LmA3/9ccRRFTRquZIigylKsrjwKAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAMZ0tAXz0/v7eLi6q8/nNCgos2CKYmttvl+E/uw02cX/M6y3IflpxgQVLu6fuScC8HDIP4ff08XVhwNMwuf3q3z9qvzP+fTUgh1+P+iHkAP4Li6mQairtTzO3T54tEFRhu5mZrk9wwYGDqo0+ds10XYILjhRUjgOI2J30ezqRvcdjAmH1dzeyu6KeCC7dFiQt5sMU8mMwe/YhV9cx1jhuQKehswRWCKvm4GvRCC3I0VUYhT6GlvNaIKyEFiCshBYIK6EltKBuAQorawYKz9oBaxWct+uXraGPf0ChYuudh7GOkKkzUGTrhpZOFTYcBY0x1hR0A7pWQFF5MYDDFJSxpdBoaDVgp93Vk3sJzmmjdjF76rLc+Zmq3dXvH8KbKCF1+nPn5svDP12HX1Om/v9fukh3d4621pC1u2oD7cv4+vDtwscJeZ/BSOsNKbur2udVtrqlVtT7DDqXBQlf7aduo1UoFPsjrzvorpaFVdGbOUwEZHPEtYeMYdXU6jZqXzcqQmiN9sHHSOCFsaQpvN0mSIdT9WoKo3UwFkLEkSTaZWtqh6exEIK+uke9xta40zpKlwvGwc+32Qf+NH2VfTMWQsBRJMMXq2t9bcZYCF8rkrZ0UUYefWp9Ofke5tl+hn4oI0oVSOnOZfjjr+/0/Yy6LsO+XWusUa1tQorAKjwOphp5KnVZzmNB7YLM+BWUGvvsPBY8L45eIc7uc/FvANxP+GdaJ+ewKOm602192+hc1sUaCSwqjzsVtnVNuFTX0utVY3sCiyxdxNset5V1nzOukcBibzrHsF8CC6EVcCxEYIHAElgAAgtAYAECC0BgAQgsiOdiCQQWx9IJLIEFwsoxCCxYW8YL07mYnsDiYAU5+kJvxtHq8nAMAhIqhVWxq2m6gN/XA8sF/OCTDqKALmEHcV+b6w6fD0jZYbkJRaD9zdiJ6rAopSu8vWuWLmt8S7IDPC+QooNo3Uh1ch+r3kjViXd4HiBthaJ0q/qZtfFTCZ90PJUCoQ+4HtX2zT0J4esdT1Nwm81oNGwDrsV7hW03xkEIWijRQuthf5oK22+jn9uDw46FEUJiqrOqtR/GQUjw6v4QWjXOG/UBwso4CAsKpq+8/WLBMWyzD9Lh9cZBSDSSTARIv+G22ppdnXEQ1iviNsh+rHpCfgjETR57D+sOuqx1g6tfUtTD4/TRgmpP3dVZ6VArJE5/vsfWlbr+0xf36XL6eBWD62n+KgpT//8p0nFFXW+BRbou6/cP4U3QQD2dvv7l4G44ljdrDTvtsqJ/128n69w7dwUrvfJ7m33T9W28Mwi6LN0VKCq8GECSscVoaE1BN6BrBTYqMqFlHSHVGKMz+F6nahSEwqGl4KwdKDxrBqxZgL0CXBRWzluB0BJWgNASViC0hBVQr0C9XT8dVj7+AQlCqz/oGvTCCnJ2F4fpto563KDT0FkCtQt5b13HxO3IjICws6JOH1x7PCZgvttK243s5TiAhQUfvTuJeuNVoF5whRurJkY/QQWC64NqXddMNyWogE+7mXt4tRtvu50JKSfTX+QusByy6xr+2E388/jvrufz+ecroXj6+7b1s4+f+XbxAmv/hfH6E+MHuljnNQqZboNNdEvCD4Hlhx4vNgLLWGGsAEJ2Uk7cAuG7KW+NA9mCyocPgfBB5esdQPygchxAxO7EJUqAVN2Ii8ABYYvZZXaBFF2HGxkYEUGnobME1g4rN+MUWpCiqzAKndzuHISV0AKEldACYYXQgmAFKKysGSg8awesVXDerl+2hj7+AYWKrXcexjpCps5Aka0bWjpV2HAUNMZYU9AN6FoBReXFAA5TUMaWQqOh1YBA3dWeinLNY9FlwYrdVdTH28u67GltyOtH9u5q+GO31mOeb7J3Wvd9vx/LirqHdQcivOJn7Sa23m9dFjqsIN1V9k5rw85KlwUZXumzdBQl91OXhQ7rtYK5f3zhuvW2MnRahTqrsevD8wAC64nLluNgptCqEFbjdb8oIQg6kkQbhWruj7EQHdZr42BXetuROq1KndWHLstYiMD62jh4rbHxCKEVIKzG628shOijiLHUWIgO66VxpKYanVaQzirU84DAitxdhfqwYsnQChhWYZ8XBFYot5p9O1JoRQ2rSM8DROywwp4z2Wrfop8nch4LHdZz16Bd3+qdVuQxMPrzgcBSIAVDK0lYCSwE1kwBpzixu0ZoJQqrdM8PAqt0ILwl2MfFoZUtrJx4R2DtwJLQythZgcA6YGgJKxBYKUJLWIHAShFawgoEVorQElYgsFKElrACgZUmtIQVCKzwpkZCQGCFDavzQGiBwAofVo8jodACgRU6rIQWCKxUYSW0YOeBlemqAK98dCFraLlKAwJruqDfkhXyy5+zytxpuWoDAmvaZY9hlTi0LsoIZoIgeiGvtY9ZrpXumu7osOZ1e+2skndanVJCYM0HQxtwn1b/bmD00HLCHYH1vIDfghbuZl9kztBpOeEOT8IhUvGW2p+I54qcv0KH9bluKJZmz51V9E5rtP6dMkJgzbsOv1+OElZBQ+vy8HwAEUeRo2/fOIgOK8lYGOFKobU7LeMgvFgwwwt8f+Suotb+/Fr3YdONn0YIWKxRR6Aa+2UcxEi4fCxsSxRo7TEwyng4Wm/jIER7pfedPt0VOqwUXVamW3GV6LR0VxD0FT9rJ7Hlfuuu0GGt12X1axZmls6qVKc1Wl/dFazxyr/G2+x76SLWPI7Rx0h0V7BCQbVrfS5rT0W5YmDdP3flcjKgqI7xYgBMjC0+gW1NQTegawU2KjKhZR0h1RijM/hep2oUhMKhpeCsHSg8awasWYC9AlwUVs5bgdASVoDQElYgtIQVUK9AvV0/HVY+/gEJQqs/6Br0wgpydheH6baOetyg09BZArULeW9dx9BVGQFhx0WdPrj2eEzAfLeVthvZy3EACws+encydFSCCgRX3LFqYvQTVCC4PqjWdc10U4IK+LSbuYdXu/G225mQcjKdwzhbguUBMvyxm/jn8d9dz+fzz1dC8fbbZeax/vq72+O+eSYQWLzceY1CpttgE92S8AOBxZIu7PUnRvcEAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAACwwL/cvBIh09+hJAAAAABJRU5ErkJggg==",

	};

	// added w/ pico-8 0.2.1: dummys listeners on document required to allow touch events inside iframe (e.g. itch.io player)

	document.addEventListener('touchstart', {});
	document.addEventListener('touchmove', {});
	document.addEventListener('touchend', {});

	// --------------------------------------------------------------------------------------------------------------------------------
	// pico-8 0.2.2: allow dropping files
	var p8_dropped_cart = null;
	var p8_dropped_cart_name = "";
	function p8_drop_file(e)
	{
		// console.log("@@ dropping file...");
	
		e.stopPropagation();
		e.preventDefault();

		let file = null;

		// dropped file
		if (e.dataTransfer && e.dataTransfer.files && e.dataTransfer.files[0])
			file = e.dataTransfer.files[0]

		// file selected via chooser
		if (!file && e.target && e.target.files && e.target.files[0])
			file = e.target.files[0];


		if (file)
		{
			// read from file
			reader = new FileReader();

			let dropped_filename = 'dropped.p8.png';
			try {
				if (typeof file.fileName !== 'undefined') dropped_filename = file.fileName;
				if (typeof file.name !== 'undefined') dropped_filename = file.name;
			}
			catch(err) {
				// was happening when inside reader.onload -- files[] becomes an empty set by that stage under Chrome on Chromebook (eh?)
			  console.log("@@ failed to set dropped file name: "+err.message+" files:"+JSON.stringify(e.dataTransfer.files));
			}

			console.log("@@ fetching dropped file: "+dropped_filename);
			reader.onload = function (event)
			{
				p8_dropped_cart = reader.result;
				p8_dropped_cart_name = dropped_filename;
				console.log("@@ finished reading dropped file: "+dropped_filename);

				// data:image/png;base64
				e.stopPropagation();
				e.preventDefault();
				codo_command = 9; // read directly from p8_dropped_cart with libb64 decoder
			};
			
			reader.readAsDataURL(file);
			
		}
		else if (e.dataTransfer)
		{
			// read from url (or data url)
			txt = e.dataTransfer.getData('Text');
			if (txt){
				p8_dropped_cart_name = "untitled.p8.png";
				p8_dropped_cart = txt;
				codo_command = 9;
			}
		}
	}


	function nop(evt) {
		evt.stopPropagation();
		evt.preventDefault();
	}
	function dragover(evt) {
		evt.stopPropagation();
		evt.preventDefault();
		Module.pico8DragOver();
	}
	function dragstop(evt) {
		evt.stopPropagation();
		evt.preventDefault();
		Module.pico8DragStop();
	}

	// --------------------------------------------------------------------------------------------------------------------------------



	var p8_buttons_hash = -1;
	function p8_update_button_icons()
	{
		var w = 24;
		var bottom_margin = 12;
		var padding = 4;
		var left = 44;
		var p8tv_mode = false;

		// buttons only appear when running
		if (!p8_is_running)
		{
			requestAnimationFrame(p8_update_button_icons);
			return;
		}

		// p8tv font page player
		if (typeof(pico8_player_button_w) !== 'undefined') 
		{
			p8tv_mode = true;
			w = Math.floor(pico8_player_button_w);
			// console.log("@@ player_button_w: "+w);
			bottom_margin = Math.floor(w*3/4) - 4;
			padding = Math.floor(w / 4);
			left = Math.floor(w * 2 / 3);
		}

		var is_fullscreen=(document.fullscreenElement || document.mozFullScreenElement || document.webkitIsFullScreen || document.msFullscreenElement);
			

		// hash based on: pico8_state.sound_volume  pico8_state.is_paused bottom_margin left is_fullscreen p8_touch_detected
		var hash = 0;
		hash = pico8_state.sound_volume;
		if (pico8_state.is_paused) hash += 0x100;
		if (p8_touch_detected)     hash += 0x200;
		if (is_fullscreen)         hash += 0x400;
		hash += bottom_margin * 0.001;
		hash += left * 1001.3;

		if (p8_buttons_hash == hash)
		{
			requestAnimationFrame(p8_update_button_icons);
			return;
		}
		
		p8_buttons_hash = hash;
		// console.log("@@ updating button icons");

		// regenerate every frame (shouldn't be expensive?)
		els = p8_document().getElementsByClassName('p8_menu_button');
		for (i = 0; i < els.length; i++)
		{
			el = els[i];
			index = el.id;
			
			if (p8tv_mode) // cludge button positions
			{
				el.style.marginBottom = bottom_margin;
				el.style.paddingBottom = bottom_margin;
				el.style.padding = 0;
				el.style.left = left; 
			}
			else
			{
				// arrrrgh
				//el.style.marginLeft = menu_buttons_extra_hack;
			}

			if (index == 'p8b_sound') index += (pico8_state.sound_volume == 0 ? "0" : "1"); // 1 if undefined
			if (index == 'p8b_pause') index += (pico8_state.is_paused > 0 ? "1" : "0");     // 0 if undefined

			new_str = '<img width='+w+' height='+w+' style="display:table; pointer-events:none;" src="'+p8_gfx_dat[index]+'">';
			if (el.innerHTML != new_str) // :/
				el.innerHTML = new_str;

			// hide all buttons for touch mode (can pause with menu buttons)
			
			var is_visible = p8_is_running;

			if (!p8_touch_detected && el.parentElement.id == "p8_menu_buttons_touch") 
//			if (el.parentElement.id == "p8_menu_buttons_touch") 
				is_visible = false;

			if (p8_touch_detected && el.parentElement.id == "p8_menu_buttons")
				is_visible = false;

			if (is_fullscreen) 
				is_visible = false;

			if (is_visible)
				el.style.display="";
			else
				el.style.display="none";
		}
		requestAnimationFrame(p8_update_button_icons);
	}

	function abs(x)
	{
		return x < 0 ? -x : x;
	}

	function pico8_buttons_event(e, step)
	{
		if (!p8_is_running) return;

		if (!document.getElementById("touch_controls_gfx")) return;

		// console.log("button event step ",step);

		if (step == 2 && typeof(pico8_mouse) !== 'undefined')
		{
			pico8_mouse[2] = 0;
		}

		// on canvas
		
		var num = 0;
		if (e.touches) num = e.touches.length;

		if (num == 0)
		{
			// no active touches: release mouse button from anywhere on page
			if (typeof(pico8_mouse) !== 'undefined')
				pico8_mouse[2] = 0;
		}
		else
		{		
			let touch = e.touches[0];

			var x = touch.clientX;
			var y = touch.clientY;
			var w = window.innerWidth;
			var h = window.innerHeight;

			let canvas = p8_document().getElementById("canvas");

			if (p8_touch_detected)
			if (typeof(pico8_mouse) !== 'undefined')
			if (canvas)
			{
				var rect = canvas.getBoundingClientRect();
				//console.log(rect.top, rect.right, rect.bottom, rect.left, x, y);

				if (x >= rect.left && x < rect.right && y >= rect.top && y < rect.bottom)
				{
					// only define pico8_mouse once it is needed (otherwise codo mouse is clobbered on desktop)

					if (is_picotron)
						pico8_mouse = [
							Math.floor((x - rect.left) * 480 / (rect.right - rect.left)),
							Math.floor((y - rect.top) * 270 / (rect.bottom - rect.top)),
							step < 2 ? 1 : 0
						];
					else
						pico8_mouse = [
							Math.floor((x - rect.left) * 128 / (rect.right - rect.left)),
							Math.floor((y - rect.top) * 128 / (rect.bottom - rect.top)),
							step < 2 ? 1 : 0
						];
					//console.log("-> x y b ", pico8_mouse[0], pico8_mouse[1], pico8_mouse[2]);
					// return; // commented -- blocks overlapping buttons
				}else
				{
					pico8_mouse[2] = 0;
				}
			}
		}

		if (document.getElementById("touch_controls_gfx").style.display != "none")
			pico8_buttons_event_virtual_dpad(e, step);
		else
			pico8_buttons_event_virtual_keyboard(e, step);
	}

	// ** dupe ** (virtual_dpad)
	function pico8_buttons_event_virtual_keyboard(e, step)
	{
		if (!p8_is_running) return;	
		if (step != 0) return;
		
		var num = 0;
		if (e.touches) num = e.touches.length;
		
		for (var i = 0; i < num; i++)
		if (e.touches[i])
		{
			var touch = e.touches[i];
			var x = touch.clientX;
			var y = touch.clientY;
			var w = window.innerWidth;
			var h = window.innerHeight;

			var r = Math.min(w,h) / 12;
			if (r > 40) r = 40;
			var keybd_h = (r*12)*132.0/200.0

			// console.log("x:",x," y:",y," keybd_h:",keybd_h," r:",r);

			if (y < h - r*9)
			{
				// no controller buttons up here; includes canvas and menu buttons at top in touch mode
			}
			else
			{
				e.preventDefault();
				
				var y1 = Math.floor((y - (h - keybd_h)) * 6 / keybd_h);
				if (y1 == 3) x -= (r*12.0/10.0)*3.0/20.0;
				if (y1 == 4) x -= (r*12.0/10.0)*6.0/20.0;
				var x1 = Math.floor(x * 10 / (r*12));

				
				if (x1 >= 0 && x1 < 10 && y1 >= 0 && y1 < 6)
				{
					// send keypress signal to pico-8

					let key_chars=[
						[
							"X{[(*-=_+X",
							"1234567890",
							"qwertyuiop",
							"asdfghjklX",
							"zxcvbnm,.X",
							"XXXX   <>/"
						],
						[
							"XXXXX[]`~X",
							`!"#$%^&@()`,
							"QWERTYUIOP",
							"ASDFGHJKLX",
							"ZXCVBNM;:X",
							`XXXX   ?'\\`
						]
					];

					let val = key_chars[p8_keyboard_state][y1].charCodeAt(x1);
					if ((y1==3 || y1==4) && x1==9) val = 13; // enter

					//if (y1==0 && x1==9) val = 9; // del
					
					if (y1==0 && x1==9) val = 8; // backspace
					if (y1==0 && x1==0) val = 27;
					if (y1==5 && x1>=0 && x1 < 4) val = -1; // shift, alt, left, right
					
					codo_key_buffer.push(val);

					// macros 
					if (p8_keyboard_state == 0)
					if (y1 == 0 && x1 >= 1 && x1 <= 3)
					{
						if (x1 == 1) codo_key_buffer.push("}".charCodeAt(0));
						if (x1 == 2) codo_key_buffer.push("]".charCodeAt(0));
						if (x1 == 3) codo_key_buffer.push(")".charCodeAt(0));

						// to do: push left-cursor here
					}

					// special: shift key (show alt keys set)
					if (y1 == 5 && x1 == 0){
						// toggle

						p8_keyboard_state = p8_keyboard_state ? 0 : 1;

						el = document.getElementById("controls_keyboard_panel");
						if (el)
							el.setAttribute("src", p8_keyboard_state ? "/gfx/controls_keyboard2.png" : "/gfx/controls_keyboard.png");
					}

					p8_give_focus(); // ** hrm.
				}
			}
		}
	}
	
	// step 0 down 1 drag 2 up (not used)
	function pico8_buttons_event_virtual_dpad(e, step)
	{
		if (!p8_is_running) return;

		pico8_buttons[0] = 0;
		
		var num = 0;
		if (e.touches) num = e.touches.length;
		
		for (var i = 0; i < num; i++)
		if (e.touches[i])
		{
			var touch = e.touches[i];
			var x = touch.clientX;
			var y = touch.clientY;
			var w = window.innerWidth;
			var h = window.innerHeight;
			
			//console.log("dpad touch ",x,y);

			var r = Math.min(w,h) / 12;
			if (r > 40) r = 40;
			
			b = 0;

			if (y < h - r*8)
			{
				// no controller buttons up here; includes canvas and menu buttons at top in touch mode
			}
			else
			{
				e.preventDefault();

				if ((y < h - r*6) && y > (h - r*8))
				{
					// menu button: half as high as X O button
					// stretch across right-hand half above X O buttons
					if (x > w - r*3) 
						b |= 0x40;

					// escape button for pwa (doesn't do anything otherwise)
					if (x < r*3){
						codo_key_buffer.push(27);
						p8_give_focus();
					}

				}
				else if (x < w/2 && x < r*6)
				{
					// stick

					mask = 0xf; // dpad
					var cx = 0 + r*3;
					var cy = h - r*3;

					deadzone = r/3;
					var dx = x - cx;
					var dy = y - cy;

					if (abs(dx) > abs(dy) * 0.6) // horizontal 
					{
						if (dx < -deadzone) b |= 0x1;
						if (dx > deadzone) b |= 0x2;
					}
					if (abs(dy) > abs(dx) * 0.6) // vertical
					{
						if (dy < -deadzone) b |= 0x4;
						if (dy > deadzone) b |= 0x8;
					}
				}
				else if (x > w - r*6)
				{
					// button; diagonal split from bottom right corner
				
					mask = 0x30;
					
					// one or both of [X], [O]
					if ( (h-y) > (w-x) * 0.8) b |= 0x10;
					if ( (w-x) > (h-y) * 0.8) b |= 0x20;
				}
			}

			pico8_buttons[0] |= b;
		
		}

	}


	var p8_update_layout_hash = -1;	
	var last_windowed_container_height = 512;
	var last_windowed_container_width = 512;

	function p8_update_layout()
	{
		var canvas = p8_document().getElementById("canvas");
		var p8_playarea = p8_document().getElementById("p8_playarea");
		var p8_container = p8_document().getElementById("p8_container");
		var p8_frame = p8_document().getElementById("p8_frame");

		var csize = 512;

		var margin_top = 0;
		var margin_left = 0;
		var aspect = p8_aspect;

		// page didn't load yet? first call should be after p8_frame is created
		if (!canvas || !p8_playarea || !p8_container || !p8_frame)
		{
			p8_update_layout_hash = -1;
			requestAnimationFrame(p8_update_layout);
			return;
		}



		// assumes frame doesn't have padding
		
		var is_fullscreen=(document.fullscreenElement || document.mozFullScreenElement || document.webkitIsFullScreen || document.msFullscreenElement);
		var frame_width = p8_frame.offsetWidth;
		var frame_height = p8_frame.offsetHeight;

		if (is_fullscreen)
		{
			// same as window
			frame_width = window.innerWidth;
			frame_height = window.innerHeight;
		}
		else{
			// never larger than window  // (happens when address bar is down in portraight mode on phone)
			frame_width  = Math.min(frame_width, window.innerWidth);
			frame_height = Math.min(frame_height, window.innerHeight);
		}

		// as big as will fit in a frame..
		csize =  Math.min(frame_width,frame_height);

		// .. but never more than 2/3 of longest side for touch (e.g. leave space for controls on iPad)
		if (p8_touch_detected && p8_is_running)
		{
			var longest_side = Math.max(window.innerWidth,window.innerHeight);
			csize = Math.min(csize, longest_side * 2/3);
		}

		// pixel perfect: quantize to closest multiple of 128
		// only when large display (desktop)
		if (aspect == 1.0) // pico-8
		if (frame_width >= 512 && frame_height >= 512)
		{
			csize = (csize+1) & ~0x7f;
		}

		// csize should never be wider / taller than parent frame
		// (otherwise stretched large when fullscreen and then return)
		// update: also -- picotron pushes out width of page and messes up touch controls formatting
		if (!is_fullscreen && p8_frame) 
		{
			// p8_frame_0 parent
			csize = Math.min(csize, last_windowed_container_height);
			csize = Math.min(csize, last_windowed_container_width / aspect);
		}


		if (is_fullscreen)
		{
			// always center horizontally
			margin_left = (frame_width - (csize * aspect))/2;

			if (p8_touch_detected)
			{
				if (window.innerWidth < window.innerHeight)
				{
					// portrait: keep at y=40 (avoid rounded top corners / camer num thing etc.)
					margin_top = Math.min(40, frame_height - csize);
				}
				else
				{
					// landscape: put a little above vertical center
					margin_top = (frame_height - csize)/4;
				}
			}
			else{
				// non-touch: center vertically
				margin_top = (frame_height - csize)/2;
			}

			// turn off temp hack
/* deleteme
			canvas.style.position = "";
			canvas.style.left = 0.0;
*/
			
		}
/* deleteme
		else
		{

			// temp hack: had to remove margin:auto from p8_container tostop blurry scale under chrome
			p8_container.style.margin = 0; // WHHHHY
			let left = (frame_width - (csize * aspect))/2;
			canvas.style.position = "relative";
			canvas.style.left = left;
			menu_buttons_extra_hack = left;

//			p8_menu_buttons.style.marginLeft = 40;//10.0 + Math.floor(left);

		}
*/

		// temporary voxatron hacks
//		if (p8_aspect > 1.0)
//		 	margin_left -= 40;

		
		// skip if relevant state has not changed

		var update_hash = csize + margin_top * 1000.3 + margin_left * 0.001 + frame_width * 333.33 + frame_height * 772.15134;
		if (is_fullscreen) update_hash += 0.1237;

		if (!is_fullscreen) // fullscreen: update every frame for safety. should be cheap!
		if (!p8_touch_detected) // mobile: update every frame because nothing can be trusted
		if (p8_update_layout_hash == update_hash)
		{
			//console.log("p8_update_layout(): skipping");
			requestAnimationFrame(p8_update_layout);
			return;
		}
		p8_update_layout_hash = update_hash;

		// record this for returning to original size after fullscreen pushes out container height (argh)
		if (!is_fullscreen && p8_frame)
		{
			last_windowed_container_height = p8_frame.parentNode.parentNode.offsetHeight;
			last_windowed_container_width = p8_frame.parentNode.parentNode.offsetWidth;
		}


		//console.log("@@ p8_update_layout(): updating "+(is_fullscreen ? "fullscreen" : "windowed")+"  csize: " + csize);
		
		// mobile in portrait mode: put screen at top (w / a little space for fullscreen button)
		// (don't cart about buttons overlapping screen)
		if (p8_touch_detected && p8_is_running && document.body.clientWidth < document.body.clientHeight)
			p8_playarea.style.marginTop = 32;
		else if (p8_touch_detected && p8_is_running) // landscape: slightly above vertical center (only relevant for iPad / highres devices)
			p8_playarea.style.marginTop = (document.body.clientHeight - csize) / 4;
		else
			p8_playarea.style.marginTop = "";

		canvas.style.width = csize * aspect;
		canvas.style.height = csize;

		// to do: this should just happen from css layout. used in fullscreen
		canvas.style.marginLeft = margin_left;
		canvas.style.marginTop = margin_top;

		// console.log("margin_left: "+margin_left+" width: "+(csize * aspect));

		p8_container.style.width = csize * aspect;
		p8_container.style.height = csize;

		if (p8_touch_detected && p8_is_running)
		{
			// turn off pointer events to prevent double-tap zoom etc (works on Android)
			// don't want this for desktop because breaks mouse input & click-to-focus when using codo_textarea
			canvas.style.pointerEvents = "none";

			p8_container.style.marginTop = "0px";

			// buttons
			
			// same as touch event handling
			var w = window.innerWidth;
			var h = window.innerHeight;
			var r = Math.min(w,h) / 12;

			if (r > 40) r = 40;

			el = document.getElementById("controls_right_panel");
			el.style.left = w-r*6;
			el.style.top = h-r*7;
			el.style.width = r*6;
			el.style.height = r*7;
			if (el.getAttribute("src") != p8_gfx_dat["controls_right_panel"]) // optimisation: avoid reload? (browser should handle though)
				el.setAttribute("src", p8_gfx_dat["controls_right_panel"]);

			el = document.getElementById("controls_left_panel");
			el.style.left = 0;
			el.style.top = h-r*6;
			el.style.width = r*6;
			el.style.height = r*6;
			if (el.getAttribute("src") != p8_gfx_dat["controls_left_panel"]) // optimisation: avoid reload? (browser should handle though)
				el.setAttribute("src", p8_gfx_dat["controls_left_panel"]);

			el = document.getElementById("controls_keyboard_panel");
			el.style.left = 0;
			el.style.top = h-r*12*(132.0/200.0);
			el.style.width = r*12;
			el.style.height = r*12*(132.0/200.0);

			if (el.getAttribute("src") == "")
				el.setAttribute("src", "/gfx/controls_keyboard.png");
			
			// scroll to cart (need to stop running with X)
			p8_frame.scrollIntoView(true);

			if (pico8_state.show_dpad == 0 && w < h) // not true when undefined
			{
				// virtual keyboard
				document.getElementById("touch_controls_gfx").style.display="none";
				document.getElementById("touch_keyboard_gfx").style.display="table";

				// hide touch menu bottons
				//document.getElementById("p8_menu_buttons_touch").style.display="none";
				
			}
			else{
				// virtual dpad
				document.getElementById("touch_controls_gfx").style.display="table";
				document.getElementById("touch_keyboard_gfx").style.display="none";
			}
			

			// don't use background -- just hide body div
			//document.getElementById("touch_controls_background").style.display="table";

		}
		else{
			// no touch
			document.getElementById("touch_controls_gfx").style.display="none";
			document.getElementById("touch_keyboard_gfx").style.display="none";

			//document.getElementById("touch_controls_background").style.display="none";
		}

		if (!p8_is_running)
		{
			p8_playarea.style.display="none";
			p8_container.style.display="flex";
			p8_container.style.marginTop="auto";

			el = p8_document().getElementById("p8_start_button");
			if (el) el.style.display="flex";
		}

		requestAnimationFrame(p8_update_layout);	
	}


	var p8_touch_detected = false;

	//addEventListener("click", function(event){alert(pico8_state.show_dpad);});

	addEventListener("touchstart", function(event)
	{
		p8_touch_detected = true;

		// hide textarea, so that virtual mobile keyboard doesn't come up
		// (and fall back to internal copy/paste -- can't paste from other apps, but can ctrl-c,v within PICO-8)
		if (codo_textarea && codo_textarea.style.display != "none")
			codo_textarea.style.display="none";

/* // deleteme
		if (typeof(pico8_state.show_dpad) === 'undefined' || pico8_state.show_dpad)
		{
			if (codo_textarea && codo_textarea.style.display != "none")
				codo_textarea.style.display="none";
		}
		else
		{
			if (codo_textarea && codo_textarea.style.display != "")
				codo_textarea.style.display="";
		}
*/


	},  {passive: true});

	function p8_create_audio_context()
	{
		// console.log("p8_create_audio_context()");
		if (pico8_audio_context) 
		{
			try {
				pico8_audio_context.resume();
			}
			catch(err) {
				console.log("** pico8_audio_context.resume() failed");
			}
			return;
		}

		var webAudioAPI = window.AudioContext || window.webkitAudioContext || window.mozAudioContext || window.oAudioContext || window.msAudioContext;			
		if (webAudioAPI)
		{
			pico8_audio_context = new webAudioAPI;

			// wake up iOS
			if (pico8_audio_context)
			{
				try {
					var dummy_source_sfx = pico8_audio_context.createBufferSource();
					dummy_source_sfx.buffer = pico8_audio_context.createBuffer(1, 1, 22050); // dummy
					dummy_source_sfx.connect(pico8_audio_context.destination);
					dummy_source_sfx.start(1, 0.25); // gives InvalidStateError -- why? hasn't been played before 
					//dummy_source_sfx.noteOn(0); // deleteme
				}
				catch(err) {
					console.log("** dummy_source_sfx.start(1, 0.25) failed");
				}
			}
		}
	}


	// just hides. can reopen in a paused state.
	// used only by mobile X button after touch_detected
	function p8_close_cart()
	{
		p8_is_running = false;
		p8_touch_detected = false;
		Module.pico8SetPaused(1);

		// hide stuff

		el = document.getElementById("p8_frame_0");
			if (el) el.style.display="none";

		// show page
		el = document.getElementById("body_0");
			if (el) el.style.display="";
		el = document.getElementById("lex_footer");
			if (el) el.style.display="";

		// (re-)show dormant players
		els = document.getElementsByClassName("dormant_player");
	  	for (i = 0; i < els.length; i++)
			els[i].style.display = ''; // show

	}


	function p8_run_cart(player_url, cart_lid, cart_url)
	{
		console.log("p8_run_cart: "+player_url+" "+cart_lid+" "+cart_url);
		p8_current_playing_lid = cart_lid;
		//codo_textarea = document.getElementById("codo_textarea_global");
		codo_textarea = document.getElementById("codo_textarea_"+cart_lid);
		
		// e.g. for "currently playing" update
		if (typeof(p8_run_cart_onrun) !== 'undefined')
		{
			p8_run_cart_onrun(cart_lid);			
		}

		if (p8_is_running)
		{
			if (cart_lid != 0){
				_cartname=[String(cart_lid)];
				codo_command = 6;
			}
			return;
		}

		p8_is_running = true;

		// create audio context and wake it up (for iOS -- needs happen inside touch event)		
		p8_create_audio_context();

		// show touch elements
		els = document.getElementsByClassName('p8_controller_area');
		for (i = 0; i < els.length; i++)
			els[i].style.display="";


		// install touch events. These also serve to block scrolling / pinching / zooming on phones when p8_is_running
			// moved event.preventDefault(); calls into pico8_buttons_event (want to let top buttons pass through)
		addEventListener("touchstart", function(event){ pico8_buttons_event(event, 0); }, {passive: false});
		addEventListener("touchmove",  function(event){ pico8_buttons_event(event, 1); }, {passive: false});
		addEventListener("touchend",   function(event){ pico8_buttons_event(event, 2); }, {passive: false});


		// load and run script
		e = document.createElement("script");
		p8_script = e;
		e.onload = function(){

			//window.alert("loaded "+p8_update_layout_hash);
			
			// show canvas / menu buttons only after loading
			el = document.getElementById("p8_playarea");
			if (el) el.style.display="table";

			if (typeof(last_pico8_player_layout_hash) !== 'undefined') // p8tv
				last_pico8_player_layout_hash = -1;
			if (typeof(p8_update_layout_hash) !== 'undefined')
				p8_update_layout_hash = -77;
			if (typeof(p8_buttons_hash) !== 'undefined')
				p8_buttons_hash = -1;
			
/*
			// happens outside; when generating player.
			Module = {};
			Module.canvas = document.getElementById("canvas");
			Module.arguments = [cart_url.toString()];
			p8_update_button_icons();
*/

			// Module.arguments = [cart_url.toString()]; // doesn't work
			// hack: use command 6 instead. will load as soon as codo_update is spinning
			// allows starting player AND choosing cart by clicking on p8tv cart
			// could just always do this anyway; is cleaner.

			if (cart_lid != 0){
				_cartname=[String(cart_lid)];
				codo_command = 6;
			}

			// install drag and drop thing

			function noopHandler(evt) {
				evt.stopPropagation();
				evt.preventDefault();
			}
			var canvas = p8_document().getElementById("canvas");

			canvas.addEventListener('dragenter', noopHandler, false);
			canvas.addEventListener('dragover', noopHandler, false);
			canvas.addEventListener('dragleave', noopHandler, false);
			canvas.addEventListener('drop', noopHandler, false);
			
			canvas.addEventListener('drop', p8_drop_file, false);

		}
		e.type = "application/javascript";
		e.src = player_url;
		e.id = "e_script";
		
		document.body.appendChild(e); // load and run

		// hide start button and show canvas / menu buttons. hide start button
		el = document.getElementById("p8_start_button");
		if (el) el.style.display="none";

		// add #playing for touchscreen devices (allows back button to close)
		if (p8_touch_detected)
		{
			window.location.hash = "#playing";
			window.onhashchange = function()
			{
				if (window.location.hash.search("playing") < 0)
					p8_close_cart();
			}
		}

		// install drag&drop listeners
		{
			let canvas = p8_document().getElementById("canvas");
			if (canvas)
			{
				canvas.addEventListener('dragenter', dragover, false);
				canvas.addEventListener('dragover', dragover, false);
				canvas.addEventListener('dragleave', dragstop, false);
				canvas.addEventListener('drop', nop, false);
				canvas.addEventListener('drop', p8_drop_file, false);
			}
		}

		// install "sure you'd like to navigate away?" thing
		window.onbeforeunload = function() {
			if (pico8_state.require_page_navigate_confirmation)
				return "Are you sure you want to navigate away?";
			else
				return null; // ok to close immediately
		}

	}

	// Gamepad code  // from @weeble's mod
	
	var P8_BUTTON_O = {action:'button', code: 0x10};
	var P8_BUTTON_X = {action:'button', code: 0x20};
	var P8_DPAD_LEFT = {action:'button', code: 0x1};
	var P8_DPAD_RIGHT = {action:'button', code: 0x2};
	var P8_DPAD_UP = {action:'button', code: 0x4};
	var P8_DPAD_DOWN = {action:'button', code: 0x8};
	var P8_MENU = {action:'menu'};
	var P8_NO_ACTION = {action:'none'};

	var P8_BUTTON_MAPPING = [
		// ref: https://w3c.github.io/gamepad/#remapping
		P8_BUTTON_O,          // Bottom face button
		P8_BUTTON_X,          // Right face button
		P8_BUTTON_X,          // Left face button
		P8_BUTTON_O,          // Top face button
		P8_NO_ACTION,         // Near left shoulder button (L1)
		P8_NO_ACTION,         // Near right shoulder button (R1)
		P8_NO_ACTION,         // Far left shoulder button (L2)
		P8_NO_ACTION,         // Far right shoulder button (R2)
		P8_MENU,              // Left auxiliary button (select)
		P8_MENU,              // Right auxiliary button (start)
		P8_NO_ACTION,         // Left stick button
		P8_NO_ACTION,         // Right stick button
		P8_DPAD_UP,           // Dpad up
		P8_DPAD_DOWN,         // Dpad down
		P8_DPAD_LEFT,         // Dpad left
		P8_DPAD_RIGHT,        // Dpad right
	];

	// Track which player is controller by each gamepad. Gamepad index i controls the
	// player with index pico8_gamepads_mapping[i]. Gamepads with null player are
	// currently unassigned - they get assigned to a player when a button is pressed.
	var pico8_gamepads_mapping = [];

	function p8_unassign_gamepad(gamepad_index) {
		if (pico8_gamepads_mapping[gamepad_index] == null) {
			return;
		}
		pico8_buttons[pico8_gamepads_mapping[gamepad_index]] = 0;
		pico8_gamepads_mapping[gamepad_index] = null;
	}


	function p8_first_player_without_gamepad(max_players) {
		var allocated_players = pico8_gamepads_mapping.filter(function(x) { return x != null; });
		var sorted_players = Array.from(allocated_players).sort();
		for (var desired = 0; desired < sorted_players.length && desired < max_players; ++desired) {
			if (desired != sorted_players[desired]) {
				return desired;
			}
		}
		if (sorted_players.length < max_players) {
			return sorted_players.length;
		}
		return null;
	}

	function p8_assign_gamepad_to_player(gamepad_index, player_index) {
		p8_unassign_gamepad(gamepad_index);
		pico8_gamepads_mapping[gamepad_index] = player_index;
	}

	function p8_convert_standard_gamepad_to_button_state(gamepad, axis_threshold, button_threshold) {
		// Given a gamepad object, return:
		// {
		//     button_state: the binary encoded Pico 8 button state
		//     menu_button: true if any menu-mapped button was pressed
		//     any_button: true if any button was pressed, including d-pad
		//         buttons and unmapped buttons
		// }
		if (!gamepad || !gamepad.axes || !gamepad.buttons) {
			return {
				button_state: 0,
				menu_button: false,
				any_button: false,
				picotron_button_state: [0,0,0,0, 0,0,0,0, 0,0,0,0, 0,0,0,0]
			};
		}
		function button_state_from_axis(axis, low_state, high_state, default_state) {
			if (axis && axis < -axis_threshold) return low_state;
			if (axis && axis > axis_threshold) return high_state;
			return default_state;
		}
		var axes_actions = [
			button_state_from_axis(gamepad.axes[0], P8_DPAD_LEFT, P8_DPAD_RIGHT, P8_NO_ACTION),
			button_state_from_axis(gamepad.axes[1], P8_DPAD_UP, P8_DPAD_DOWN, P8_NO_ACTION),
		];

		var button_actions = gamepad.buttons.map(function (button, index) {
			var pressed = button.value > button_threshold || button.pressed;
			if (!pressed) return P8_NO_ACTION;
			return P8_BUTTON_MAPPING[index] || P8_NO_ACTION;
		});

		var all_actions = axes_actions.concat(button_actions);
		
		var menu_button = button_actions.some(function (action) { return action.action == 'menu'; });
		var button_state = (all_actions
			.filter(function (a) { return a.action == 'button'; })
			.map(function (a) { return a.code; })
			.reduce(function (result, code) { return result | code; }, 0)
		);
		var any_button = gamepad.buttons.some(function (button) {
			return button.value > button_threshold || button.pressed;
		});

		any_button |= button_state; //jww: include axes 0,1 as might be first intended action

		// picotron

		var picotron_button_state = [
			-gamepad.axes[0], gamepad.axes[0], -gamepad.axes[1], gamepad.axes[1],
			gamepad.buttons[1].value, gamepad.buttons[0].value, 
			gamepad.buttons.length > 9 ? Math.max(gamepad.buttons[8].value, gamepad.buttons[9].value) : 0, // menu button
			0, // 7: reserved

			-gamepad.axes[2], gamepad.axes[2], -gamepad.axes[3], gamepad.axes[3], // secondary stick
			gamepad.buttons[2].value, // diamond-L
			gamepad.buttons[3].value, // diamond-U
			gamepad.buttons[4].value, gamepad.buttons[5].value  // shoulder L, R
		];

		// dpad
		if (gamepad.buttons.length >= 16){
			picotron_button_state[0] = Math.max(picotron_button_state[0], gamepad.buttons[14].value);
			picotron_button_state[1] = Math.max(picotron_button_state[1], gamepad.buttons[15].value);
			picotron_button_state[2] = Math.max(picotron_button_state[2], gamepad.buttons[12].value);
			picotron_button_state[3] = Math.max(picotron_button_state[3], gamepad.buttons[13].value);
		}

		// extra menu button: big one in the middle
		if (gamepad.buttons.length >= 17)
			picotron_button_state[6] = Math.max(picotron_button_state[6], gamepad.buttons[16].value);

		// picotron expects integer values 0..32767
		for (var j=0; j < 16; j++)
		{
			picotron_button_state[j] = Math.max(0, Math.min(Math.floor(picotron_button_state[j] * 32767.0), 32767)); 
			if (picotron_button_state[j] >= 8192){
				any_button |= 0xff;
				//console.log("btn "+j+": "+picotron_button_state[j]);
			}
		}

		return {
			button_state,
			menu_button,
			any_button,
			picotron_button_state
		};
	}

	// jww: pico-8 0.2.1 version for unmapped gamepads, following p8_convert_standard_gamepad_to_button_state
	// axes 0,1 & buttons 0,1,2,3 are reasonably safe. don't try to read dpad.
	// menu buttons are unpredictable, but use 6..8 anyway (better to have a weird menu button than none)
	function p8_convert_unmapped_gamepad_to_button_state(gamepad, axis_threshold, button_threshold) {

		if (!gamepad || !gamepad.axes || !gamepad.buttons) {
			return {
				button_state: 0,
				menu_button: false,
				any_button: false,
				picotron_button_state : [0,0,0,0, 0,0,0,0, 0,0,0,0, 0,0,0,0]
			};
		}

		var button_state = 0;

		if (gamepad.axes[0] && gamepad.axes[0] < -axis_threshold) button_state |= 0x1;
		if (gamepad.axes[0] && gamepad.axes[0] > axis_threshold)  button_state |= 0x2;
		if (gamepad.axes[1] && gamepad.axes[1] < -axis_threshold) button_state |= 0x4;
		if (gamepad.axes[1] && gamepad.axes[1] > axis_threshold)  button_state |= 0x8;

		// buttons: first 4 taken to be O/X, 6..8 taken to be menu button

		for (j = 0; j < gamepad.buttons.length; j++)
		if (gamepad.buttons[j].value > 0 || gamepad.buttons[j].pressed)
		{
			if (j < 4)
				button_state |= (0x10 << (((j+1)/2)&1)); // 0 1 1 0 -- A,X -> O,X on xbox360
			else if (j >= 6 && j <= 8)
				button_state |= 0x40;
		}

		var menu_button = button_state & 0x40;


		var any_button = gamepad.buttons.some(function (button) {
			return button.value > button_threshold || button.pressed;
		});

		any_button |= button_state; //jww: include axes 0,1 as might be first intended action

		// picotron: use pico-8
		var picotron_button_state = [
			(button_state &  1) ? 0x7fff : 0,
			(button_state &  2) ? 0x7fff : 0,
			(button_state &  4) ? 0x7fff : 0,
			(button_state &  8) ? 0x7fff : 0,
			(button_state & 16) ? 0x7fff : 0,
			(button_state & 32) ? 0x7fff : 0,
			(button_state & 64) ? 0x7fff : 0,
			0,
			0,0,0,0, 0,0,0,0
		];
		
		
		return {
			button_state,
			menu_button,
			any_button,
			picotron_button_state
		};
	}
	
	// gamepad  https://developer.mozilla.org/en-US/docs/Web/API/Gamepad_API/Using_the_Gamepad_API
	// (sets bits in pico8_buttons[])
	function p8_update_gamepads() {
		var axis_threshold = 0.3;
		var button_threshold = 0.5; // Should be unnecessary, we should be able to trust .pressed
		var max_players = 8;
		var gps = navigator.getGamepads() || navigator.webkitGetGamepads();

		if (!gps) return;

		// In Chrome, gps is iterable but it's not an array.
		gps = Array.from(gps);

		pico8_gamepads.count = gps.length;
		while (gps.length > pico8_gamepads_mapping.length) {
		    pico8_gamepads_mapping.push(null);
		}

		var menu_button = false;
		var gamepad_states = gps.map(function (gp) {
			return (gp && gp.mapping == "standard") ?
				p8_convert_standard_gamepad_to_button_state(gp, axis_threshold, button_threshold) :
				p8_convert_unmapped_gamepad_to_button_state(gp, axis_threshold, button_threshold);
		});

		// Unassign disconnected gamepads.
		// gps.forEach(function (gp, i) { if (gp && !gp.connected) { p8_unassign_gamepad(i); }});
		gps.forEach(function (gp, i) { if (!gp || !gp.connected) { p8_unassign_gamepad(i); }}); // https://www.lexaloffle.com/bbs/?pid=87132#p

		// Assign unassigned gamepads when any button is pressed.
		gamepad_states.forEach(function (state, i) {
			if (state.any_button && pico8_gamepads_mapping[i] == null) {
				var first_free_player = p8_first_player_without_gamepad(max_players);
				p8_assign_gamepad_to_player(i, first_free_player);
			}
		});

		// Update pico8_buttons array.
		gamepad_states.forEach(function (gamepad_state, i) {
			if (pico8_gamepads_mapping[i] != null) {
				pico8_buttons[pico8_gamepads_mapping[i]] = gamepad_state.button_state;
				picotron_buttons[pico8_gamepads_mapping[i]] = gamepad_state.picotron_button_state;
			}
		});

		// Update menu button.
		// Pico 8 only recognises the menu button on the first player, so we
		// press it when any gamepad has pressed a button mapped to menu.
		if (gamepad_states.some(function (state) { return state.menu_button; })) {
			pico8_buttons[0] |= 0x40;
			if (picotron_buttons[0]) picotron_buttons[0][6] = 0xff; // ditto for picotron
		}

		requestAnimationFrame(p8_update_gamepads);
	}
	requestAnimationFrame(p8_update_gamepads);

	// End of gamepad code


	// key blocker. prevent cursor keys from scrolling page while playing cart.
	// also don't act on M, R so that can mute / reset cart
	document.addEventListener('keydown',
	function (event) {
		event = event || window.event;
		if (!p8_is_running) return;

		if (pico8_state.has_focus == 1)
			if ([17,88,67,86].indexOf(event.keyCode) < 0) // block all keypresses except ctrl,x,c,v (need for codo_textfield clipboard)
				if (event.preventDefault) event.preventDefault();

		// extra keys to block from picotron shell
		// block: cursors(37..40), M (77) R (82) P (80), tab (9)  pageup/down(33,34)  slash (191)
		if (false) // delete this -- handle above
		if (is_picotron)
		if (pico8_state.has_focus == 1)
			if ([32, 37, 38, 39, 40, 77, 82, 80, 9, 33, 34, 191].indexOf(event.keyCode) > -1)       
				if (event.preventDefault) event.preventDefault();

	},{passive: false});

	// same as in codo_update_js_textfield()
	function p8_give_focus()
	{
		el = (typeof codo_textarea === 'undefined') ? document.getElementById("codo_textarea") : codo_textarea;
		if (el)
		{
			el.focus();
			el.select();
		}
	}

	function p8_request_fullscreen() {

		var is_fullscreen=(document.fullscreenElement || document.mozFullScreenElement || document.webkitIsFullScreen || document.msFullscreenElement);

		if (is_fullscreen)
		{
			 if (document.exitFullscreen) {
		        document.exitFullscreen();
		    } else if (document.webkitExitFullscreen) {
		        document.webkitExitFullscreen();
		    } else if (document.mozCancelFullScreen) {
		        document.mozCancelFullScreen();
		    } else if (document.msExitFullscreen) {
		        document.msExitFullscreen();
		    }
			return;
		}
		
		var el = document.getElementById("p8_playarea");

		if ( el.requestFullscreen ) {
			el.requestFullscreen();
		} else if ( el.mozRequestFullScreen ) {
			el.mozRequestFullScreen();
		} else if ( el.webkitRequestFullScreen ) {
			el.webkitRequestFullScreen( Element.ALLOW_KEYBOARD_INPUT );
		}
	}


var p8_aspect = 1.0;

function activate_p8_player(player_url, cart_lid, cart_url, new_parent_id, dormant_player_id)
{
	var p8_frame_0 = document.getElementById("p8_frame_0");
	var new_parent = document.getElementById(new_parent_id);
	var dormant_player = document.getElementById(dormant_player_id);

	p8_aspect = 1.0;
	if (player_url.indexOf("vox") >= 0) is_voxatron = true;
	if (player_url.indexOf("picotron") >=0 || player_url.indexOf("playground")>= 0) is_picotron = true;


	if (is_voxatron) p8_aspect = 820.0/512.0;
	if (is_picotron) p8_aspect = 480.0/270.0;


	if (!p8_frame_0)
	{
		console.log("@@ could not find p8_frame_0");
		return;
	}

	p8_frame_0.parentNode.removeChild(p8_frame_0);
	new_parent.appendChild(p8_frame_0);

	//p8_frame_0.style.display="table";
	p8_frame_0.style="display:table; width:100%;height:100%; max-width:100vw;max-height:100vh;  min-width:256px;min-height:256px;margin:0px;background-color:#111"
	
	dormant_player.style.display = 'none';

	// bbs player: can remove entire page and move player div to front
	// (differs from exported player approach

	if (p8_touch_detected)
	{
		el = document.getElementById("body_0");
			if (el) el.style.display="none";
		el.parentNode.appendChild(document.getElementById("p8_frame_0"));

		el = document.getElementById("lex_footer");
			if (el) el.style.display="none";
	}

	// run!
	p8_run_cart(player_url, cart_lid, cart_url);

	// load cart menu
	embedded = (window.parent && window.parent != window) ? 1 : 0;

	// to do: decide cab (and make cab system clearer. count as bbs play -- need for voxatron embeds)

	//var el = document.getElementById("more_carts_global");
	//if (!el) console.log("@@ could not find "+"more_carts_"+cart_lid);
	//if (el) // only load if can find element for it
	{
		microAjax("/bbs/on_play.php?id="+cart_lid+"&embedded="+embedded+"&cab=0",
			function (retdata){
				var el = document.getElementById("more_carts_"+cart_lid);
				//var el = document.getElementById("more_carts_global");
				if (el) el.innerHTML = retdata;
			}
		);
	}

	// show dormant frames on other carts // was set_active_widget()
	els = document.getElementsByClassName("dormant_player");
  	for (i = 0; i < els.length; i++)
	if (els[i] != dormant_player)
		els[i].style.display = ''; // show


	// safety. should be unnecessary :|
	// when running wasm version, canvas seems right size, but then shrinks. sdl? to do: investigate
	setTimeout(function(){
		p8_update_layout_hash = -56;
	},200);	
	setTimeout(function(){
		p8_update_layout_hash = -56;
	},300);	
	setTimeout(function(){
		p8_update_layout_hash = -57;
	},500);
	setTimeout(function(){
		p8_update_layout_hash = -58;
	},1000);
	setTimeout(function(){
		p8_update_layout_hash = -59;
	},2000);

}

function toggle_cart_menu(div_id)
{
	var el=$(div_id);
	if (el)
	{
		el.style.display = (el.style.display=='none') ? 'table' : 'none';
		var slider_el = el.childNodes[1];

		if (true)
		{
			left_target = 0;
			slider_el.style.left = (left_target + 540)+'px';

			poll_function(200, 10,
			function(q){
				q= 1 - (1-q)*(1-q);
				slider_el.style.left = (left_target + (1-q)*540)+'px';
			});
		}
		codo_running = (el.style.display == 'none'); // running if hidden
		codo_command = 5; codo_command_p = !codo_running;
	}
}

// for downloading saved carts
function download_browser_file(filename, contents)
{
  var element = document.createElement('a');
  if (filename.substr(filename.length - 7) == ".p8.png")
  	element.setAttribute('href', 'data:image/png;base64,' + encodeURIComponent(contents));
  else if (filename.substr(filename.length - 4) == ".wav")
	  	element.setAttribute('href', 'data:audio/x-wav;base64,' + encodeURIComponent(contents));
  else
  	element.setAttribute('href', 'data:text/plain;charset=utf-8,' + encodeURIComponent(contents));
  element.setAttribute('download', filename);
  element.style.display = 'none';
  document.body.appendChild(element);
  element.click();
  document.body.removeChild(element);
}

</script><STYLE TYPE="text/css">
	<!--.p8_menu_button{
	opacity:0.2;
	padding:4px;
	display:table;
	width:24px;	
	height:24px;
}


.p8_menu_button:hover{
	opacity:1.0;
	cursor:pointer;
}

canvas{
    image-rendering: optimizeSpeed;
    image-rendering: -moz-crisp-edges;
    image-rendering: -webkit-optimize-contrast;
    image-rendering: optimize-contrast;
    image-rendering: pixelated;
    -ms-interpolation-mode: nearest-neighbor;
	border: 0px;
	cursor: none;
}


.button_gfx{
	stroke-width:2;
	stroke: #ffffff;
	stroke-opacity:0.4;
	fill-opacity:0.2;
	fill:black;
}

.button_gfx_icon{
	stroke-width:3;
	stroke: #909090;
	stroke-opacity:0.7;
	fill:none;
}

.p8_start_button{
	cursor:pointer;
	-repeat center;
	-webkit-background-size:cover; -moz-background-size:cover; -o-background-size:cover; background-size:cover;
}

.p8_menu_buttons{
	display: flex;
  	flex-direction: column;
	height:512px;
	background-color:#f8a;
}

@media screen and (max-width: 800px)
{
	.cart_player_wrapper{
		width:384px; 
		height:384px;
	}
	.p8_menu_buttons{
		margin-top:0px;
		display:none;
	}
}




-->
	</STYLE>
	<div id="p8_frame_0" style="display:none; width:100%;height:100%; max-width:95vw;max-height:95vh; min-width:256px;min-height:256px;margin:auto;background-color:#111">
	<div id="p8_frame"   style="display:flex; width:100%;height:100%; max-width:95vh; max-height:95vw;min-width:256px;min-height:256px;margin:auto;">
	<textarea id="codo_textarea_sagabobbolinha-0" class="emscripten" style="display:none; position:absolute; left:-9999px; height:0px; overflow:hidden"></textarea><input id="p8_file_chooser" type="file" name="name" style="display: none;" onchange='p8_drop_file(event)'/><div style="position:absolute">

		<div id="cart_menu_sagabobbolinha-0" 
		style="
			display:none;
			position:absolute;
			width:696px; height:640px; 
			max-width:696px; max-height:640px; 
			z-index:200; 
			overflow:hidden;
			padding:0px;
		"
		>

		<div 
			style="
				background: rgba(24.0,24.0,42.0,0.95);
				position:relative;
				top:0px;
				left:0px;
				margin:0px;
				display:block;
				width:688px;
				height:632px;
				padding-left:8px;
				padding-top:8px;
				overflow:hidden;
			"
		>
	<div style="margin:8px; margin-top:12px; margin-bottom:20px; width:100%; height:128px; float:left"><div style="margin-top:8px; margin-left:px; width:128px; height:128px; float:left;
				background:url('/bbs/thumbs/pico8_sagabobbolinha-0.png') no-repeat center;
				-webkit-background-size:cover; -moz-background-size:cover; -o-background-size:cover; background-size:cover;
			">
			</div><div style="padding:8px; padding-left:32px; display:table"><a target="_parent" href="https://www.lexaloffle.com/bbs/?pid=sagabobbolinha#p">
					<div style="font-size:16pt; color:#fff; margin-bottom:8px">sagabobbolinha</div>
				</a><div style="padding-bottom:12px"><a target="_parent" style="color:#fab" href="/bbs/cposts/sa/sagabobbolinha-0.p8.png">Cart File</a> | <a target="_parent" style="color:#fab" href="https://www.lexaloffle.com/bbs/?pid=sagabobbolinha-0#p">Forum Post</a> | </div>
					<table cellpadding=0 cellspacing=8><tr><td rowspan=2>
						<a target="_parent" href=https://www.lexaloffle.com/bbs/?uid=156559><img src="/bimg/pi/pi15.png" width=48></a>
					</td><td>
						<a target="_parent" style="color:#fab" href="https://www.lexaloffle.com/bbs/?uid=156559&mode=carts">More cartridges</a> by 
							<a target="_parent" href=https://www.lexaloffle.com/bbs/?uid=156559><b>Well</b></a>
					</td></tr><tr><td>
						<a target=_rss href="/bbs/feed.php?uid=156559" class=social_button>
	<img src="/gfx/so_rss.png" width=24 height=24 
		style="float:left; margin-left:4px; margin-top:0px; margin-bottom:4px">
	</a>
					</td></tr></table>
				</div></div><div style="display:table; font-size:14pt; color:#fff; width:100%; padding:4px; padding-top:24px; ">More Cartridges  
				<a target="_parent" style="font-size:10pt; color:#aaa" href="https://www.lexaloffle.com/bbs/?cat=7#sub=2&mode=carts">[View All]</a>
			</div><div id="more_carts_sagabobbolinha-0"></div></div></div></div>

	<div id="p8_menu_buttons_touch" style="position:absolute; width:100%; z-index:10; left:0px; top:0px;">
		<div class="p8_menu_button" id="p8b_full"  style="float:left;margin-left:10px" onClick="p8_give_focus(); p8_request_fullscreen();"></div>
		<div class="p8_menu_button" id="p8b_sound" style="float:left;margin-left:10px" onClick="p8_give_focus(); p8_create_audio_context(); Module.pico8ToggleSound();"></div>
		<div class="p8_menu_button" id="p8b_close" style="float:right; margin-right:10px" onClick="p8_close_cart();"></div>
	</div>

	<div id="p8_container"
		style="margin:auto; display:table;"
		onclick="if (!p8_is_running) {p8_create_audio_context(); p8_run_cart('/play/pico8_0207.js', 'sagabobbolinha-0', '/bbs/cposts/sa/sagabobbolinha-0.p8.png');}">




		<div id="p8_playarea" style="display:none; margin:auto;
			-webkit-user-select:none; -moz-user-select: none; user-select: none; -webkit-touch-callout:none;
		">

			<div  id="touch_controls_background"
				  style=" pointer-events:none; display:none; background-color:#000; opacity:0.5;
						 position:fixed; top:0px; left:0px; border:0; width:100vw; height:200vh; overflow:hidden">
				&nbsp
			</div>

			
			<div id="p8_playarea_flex" style="display:flex; position:relative">

				<canvas class="emscripten" id="canvas" oncontextmenu="event.preventDefault();">
				</canvas>

				<div class=p8_menu_buttons id="p8_menu_buttons" style="margin-left:10px;">

					<div class="p8_menu_button" style="position:absolute; margin-top:20px" id="p8b_cart"  onClick="p8_give_focus(); toggle_cart_menu('cart_menu_sagabobbolinha-0');"></div>

					<div class="p8_menu_button" style="position:absolute; bottom:125px" id="p8b_controls" onClick="p8_give_focus(); Module.pico8ToggleControlMenu();"></div>					
					<div class="p8_menu_button" style="position:absolute; bottom:90px" id="p8b_pause" onClick="p8_give_focus(); Module.pico8TogglePaused(); p8_update_layout_hash = -22;"></div>
					<div class="p8_menu_button" style="position:absolute; bottom:55px" id="p8b_sound" onClick="p8_give_focus(); p8_create_audio_context(); Module.pico8ToggleSound();"></div>

					<div class="p8_menu_button" style="position:absolute; bottom:20px" id="p8b_full" onClick="p8_give_focus(); p8_request_fullscreen();"></div>
				</div>


			</div>

			<!-- display after first layout update -->

			<div  id="touch_controls_gfx"
				  style=" pointer-events:none; display:table; 
						 position:fixed; top:0px; left:0px; border:0; width:100vw; height:100vh">

					<img src="" id="controls_right_panel" style="position:absolute; opacity:0.5;">
					<img src="" id="controls_left_panel" style="position:absolute;  opacity:0.5;">
					
			</div> <!-- touch_controls_gfx -->

			<div  id="touch_keyboard_gfx"
				  style=" pointer-events:none; display:table; 
						 position:fixed; top:0px; left:0px; border:0; width:100vw; height:100vh">

					<img src="" id="controls_keyboard_panel" style="position:absolute; opacity:0.5;">
					
			</div> <!-- touch_keyboard_gfx -->

		</div> <!--p8_playarea -->
	</div> <!-- p8_container -->

</div> <!-- p8_frame -->
</div> <!-- size limit -->

<script type="text/javascript">p8_update_layout(); p8_update_button_icons();

	var canvas = document.getElementById("canvas");
	Module = {};
	Module.canvas = canvas;

	// pointer lock request needs to be inside a canvas interaction event
	// pico8_state.request_pointer_lock is true when 0x5f2d bit 0 and bit 2 are set -- poke(0x5f2d,0x5) 
	// note on mouse acceleration for future: // https://github.com/w3c/pointerlock/pull/49
	canvas.addEventListener("click", function()
	{
		if (!p8_touch_detected)
			if (pico8_state.request_pointer_lock)
			{
				// console.log("requesting lock");
				canvas.requestPointerLock();
			}
	});
Module.arguments = ["/bbs/cposts/sa/sagabobbolinha-0.p8.png"];
</script>
		<div id="cart_player_sagabobbolinha-0" style="overflow:hidden; display:; width:740px; 
			max-width:95vw; height:640px; max-height:95vw; background-color:#111">

			<div class="dormant_player" id="cart_player_dormant_sagabobbolinha-0" style="">

				<div style="position:absolute; z-index:20; padding:8px; max-width:740px;">
					<div style="font-size:15pt">
						<a  href="https://www.lexaloffle.com/bbs/?pid=sagabobbolinha#p">sagabobbolinha</a>
					</div>				
					<div style="font-size:11pt; margin-top:4px">
						by <a  href="https://www.lexaloffle.com/bbs/?uid=156559">Well</a>
					</div>					
				</div>
				
	
				<center><div id="dormant_label_container" style="display:; position:relative; background-color:#000;
									width:640; height:640; max-width:95vw; max-height:95vw; align-items:center;">


					<div style="display:flex; position:absolute; z-index:10; width:100%; height:100%; align-items:center;">
						
						<img style="cursor:pointer; width:80px; height:80px; margin:auto;"
						onClick="activate_p8_player('/play/pico8_0207.js', 'sagabobbolinha-0', '/bbs/cposts/sa/sagabobbolinha-0.p8.png', 'cart_player_sagabobbolinha-0', 'cart_player_dormant_sagabobbolinha-0');"
						src="/gfx/play80.png"/>
						
					</div>


					<img src="/bbs/thumbs/pico8_sagabobbolinha-0.png" style="opacity:0.7; width:100%; height:100%; ">

		
				</div></center>
			
			</div> <!-- dormant -->

		</div>
	<div style="display:table; width:100%; background-color:#222; padding-top:2px; padding-bottom:2px">
								<div class=desktop_div style="margin-top:4px;margin-left:8px;float:left;">
								<a href="/bbs/cposts/sa/sagabobbolinha-0.p8.png"><img src="/gfx/cart32.png" width=16 height=20></a>
								</div>
								
								<div style="margin-top:6px;margin-left:4px;float:left;">
								<font color=#999 size=1>
								
								<a title="Open Cartridge File" href="/bbs/cposts/sa/sagabobbolinha-0.p8.png">Cart</a> #sagabobbolinha-0

								| <span title="2026-11-29 20:53:11" >2026-11-29</span>

			 | 
	<a style="cursor:pointer;" 
	onclick='
 		
 		var el = document.getElementById("cartsrc_sagabobbolinha-0");
 		
 		if (el.style.display == "none")
		{
 			el.style.display = "";
			//print_cart_code("https://www.lexaloffle.com/bbs/cposts/sa/sagabobbolinha-0.p8.png", "cartsrc_sagabobbolinha-0");
		}
 		else
 			el.style.display = "none";
 		
		/*
 		microAjax("/bbs/snippet.php?cart_id=sagabobbolinha-0&src=1",
				function (retdata){
					var el = document.getElementById("cartsrc_sagabobbolinha-0");
					el.innerHTML = retdata;
					
				}
			);
		*/
 	'>
 	Code &#9661;</a>
	<span  class=desktop_div >
	|
	<a style="cursor:pointer;" 
	onclick='
 		
 		var el = document.getElementById("cartembed_sagabobbolinha-0");
 		
 		if (el.style.display == "none")
 			el.style.display = "";
 		else
 			el.style.display = "none";
 	'>
 	Embed &#9661;</a>
 	</span> | <span class="desktop_div" style="color:#666">License:</span> <a target=_cc4 href="https://creativecommons.org/licenses/by-nc-sa/4.0/" style="color:#aaa">CC4-BY-NC-SA</a></div>
								
								<div class="desktop_div" style="float:right; margin-right:10px; margin-top:2px">
	<div style="display:flex; align-items: center; cursor:pointer;"
		class="rate_200074_fav"
		
	
			onclick="window.alert('Please log in first.')">
	<div 
		style="display:table; width:20px; height:20px"
		title="Add to your favourites collection"
		class="i_rate_200074_fav"
	>
			<img src="/gfx/set_fav0.png" width=20 height=20>
		</div></div></div>
								<div class="desktop_div" style="float:right; margin-right:10px; margin-top:2px">
	<div style="display:flex; align-items: center; cursor:pointer;"
		class="rate_200074_like"
		
	
			onclick="window.alert('Please log in first.')">
	<div 
		style="display:table; width:20px; height:20px"
		title="Give this post a star"
		class="i_rate_200074_like"
	>
			<img src="/gfx/set_like0.png" width=20 height=20>
		</div><div style="margin-left:4px; margin-right:6px; margin-top:2px; font-size:9pt; color:#999">1</div></div></div>
								
								</font></div></div></div>
 	<div style="max-width:740px; border:0px; margin:0px; padding:0px; background-color:#224; display:none" id="cartsrc_sagabobbolinha-0" >
	
		<iframe  loading="lazy" src="/bbs/snippet.php?cart_id=sagabobbolinha-0&src=1" style="width:100%; height:400px; border:none; overflow:hidden"></iframe>


	</div>
 	
	 	<div style="width:620px; display:none; background-color:#222;" id="cartembed_sagabobbolinha-0">
	
			<div style="padding:8px; display:table; color:#fff; width:100%">
				Copy and paste the snippet below into your HTML.
			</div> 
		
		
		<div style="padding:10px;">
		 	<textarea rows=5 class=lexinput  style="width:580px;height:50px;background-color:#fed;font-size:10pt;"><iframe src="https://www.lexaloffle.com/bbs/widget.php?pid=sagabobbolinha" allowfullscreen width="621" height="513" style="border:none; overflow:hidden"></iframe></textarea>
		</div>
		</div>
 	<br></p>
<p><strong>A SAGA DE BOB BOLINHA</strong></p>
<p>Bob levou um fora da Bia... e decidiu mudar de vida! Corra pela cidade, pelo parque e pela praia em 10 fases e ajude o Bob a ir dos 100 kg at&eacute; os 70 kg.</p>
<p><strong>Controles</strong><br />
⬆️⬇️ troca de faixa<br />
🅾️ (Z) pula<br />
❎ (X) segure para correr</p>
<p><strong>Como jogar</strong></p>
<ul>
<li>Pegue comidas leves (aura verde) e desvie das cal&oacute;ricas (aura vermelha)</li>
<li>Ma&ccedil;&atilde; dourada a partir da fase 5</li>
<li>Mapa com 10 fases, 3 dificuldades e estrelas para conquistar</li>
</ul>
<hr />
<p><strong>English:</strong> Bob got dumped by Bia... time for a change! Run through the city, the park and the beach across 10 stages and help Bob go from 100 kg down to 70 kg. Grab healthy food (green halo), dodge the junk food (red halo).</p>
<p><a href="/bbs/?pid=200074#p"> <span style="font-size: 16px;"><span style="color: #ffaabb;"> [ Continue Reading.. ] </span></span> </a></p></div><div style="display:table; margin-bottom:8px; margin-top: 8px"><a href="/bbs/?cat=7#tag=runner"><span class="tag">runner</span></a> <a href="/bbs/?cat=7#tag=portuguese"><span class="tag">portuguese</span></a> <a href="/bbs/?cat=7#tag=brazil"><span class="tag">brazil</span></a> </div>
			<div class=form_button style="float:left; margin-right:12px; margin-bottom:-10px" 
				onclick="toggle_set_button('rate_200074_like', 200074, 'like', 1);"
			>
				
	<div style="display:flex; align-items: center; cursor:pointer;"
		class="rate_200074_like"
		
	
			onclick="window.alert('Please log in first.')">
	<div 
		style="display:table; width:20px; height:20px"
		title="Give this post a star"
		class="i_rate_200074_like"
	>
			<img src="/gfx/set_like0.png" width=20 height=20>
		</div><div style="margin-left:4px; margin-right:6px; margin-top:2px; font-size:9pt; color:#999">1</div></div>
			</div>
		
			<div class=form_button style="float:left; margin-right:12px; margin-bottom:-10px" 
				onclick="toggle_set_button('rate_200074_fav', 200074, 'fav', 2);"
			>
				
	<div style="display:flex; align-items: center; cursor:pointer;"
		class="rate_200074_fav"
		
	
			onclick="window.alert('Please log in first.')">
	<div 
		style="display:table; width:20px; height:20px"
		title="Add to your favourites collection"
		class="i_rate_200074_fav"
	>
			<img src="/gfx/set_fav0.png" width=20 height=20>
		</div></div>
			</div>
		<a href="/bbs/?tid=160822#comments">
			<div class=form_button style="float:left; margin-right:12px; margin-bottom:-10px" >
				<img src="/gfx/i_discuss1.png" style="width:18px; height:16px; margin-right:8px; padding-top:2px; margin-bottom:-2px">
				0 comments
			</div>
		</a>
		</div></div></div></div></div><br><div style="width:100%; height:1px; background-color:#555; margin-bottom:10px"></div><div style="display:block; width:100%; max-width:100%;
			padding-bottom:0px;  margin-bottom:0px; margin-bottom:-16px; padding-bottom:0px "><div id=p style="padding:8px; display:block;"><div id=p200068 style="display:flex; 
		min-width:240px; margin-bottom:16px; 
		"><div class="desktop_div"
			style=" margin-right:16px; padding-top:6px; min-width:72px; padding-right:8px; ">
			<center><a href=/bbs/?uid=135342><img class=avatar width=64 height=64 src="/bimg/pi/pi14.png">
			<br>
		</a><div style="min-width:54px; max-width:66px; display:table"></div> 
			</center>
			</div><div style="width:100%;"><div style="display:flex; width:100%; justify-content: space-between;"><div><div style="font-size:32px; color:#ccc;"><a href="/bbs/?tid=160819">DISKOS</a></div><div style="display:table;color:#49f;font-size:10pt">
	<a href="/bbs/?uid=135342"><b style="color:#fff;font-size:12pt">Damobmafia</b></a>
	 &#8226; <a class="mobile_div" title="2026-11-29 17:52" href="/bbs/?pid=200068#p" style="color:#f8a">2026-11-29</a><a class="desktop_div" title="2026-11-29 17:52" href="/bbs/?pid=200068#p" style="color:#f8a">2026-11-29 17:52</a> &#8226; <div class=breadcrumbs style="display:inline; margin-left:0px; margin-top:4px"><div class=desktop_div><a href="/bbs">BBS</a>></div><a href="/bbs/?cat=7"> PICO-8</a>><a href="/bbs/?cat=7#sub=2"style="color:#fff">Cartridges</a></div></div></div><div style="max-width:64px; margin-left:4px"><div style="display:table; min-width:48px; min-height:48px">
		<div style=" margin:2px; background-color:#444;"><center>
				<div style="padding:8px; padding-left:8px; padding-right:8px;
					background-color:#444; display:table; cursor:pointer;
					"
				onClick="
					el1 = document.getElementById('set_extra_200068');
					if (toggle_visible(el1))
						install_dismisser(el1);
				">
					<img src="/gfx/top_drop.png" style="min-width:12px">
				</div> </center>  
		</div>
	
		</div>
	</div></div>
		<div id="set_extra_200068" style="display:none; float:right; width:288px; position:relative; top:34px; left:34px;
		"  >
		<div style=" padding:8px; background-color:#444;
			position:absolute; width:288px; 
			z-index: 300;
			box-shadow: -14px 14px 16px rgba(0.2, 0.0, 0.4, 0.1);
			"><div style="  margin:2px;">
			<div style="padding:4px; display:flex; background-color:#444;">
	<div style="display:flex; align-items: center; cursor:pointer;"
		class="rate_200068_watch"
		
	
			onclick="window.alert('Please log in first.')">
	<div 
		style="display:table; width:20px; height:20px"
		title=""
		class="i_rate_200068_watch"
	>
			<img src="/gfx/set_watch0.png" width=20 height=20>
		</div></div>
				<div style="margin-left:10px; cursor:pointer"
	onclick="toggle_set_button('rate_200068_watch', 200068, 'watch', 12);">Subscribe to this Thread<br><span style="color:#999;font-size:9pt">
			(Receive email notifications)</span></div>	</div>
		  </div><div style="  margin:2px;">
			<div style="padding:4px; display:flex; background-color:#444;">
	<div style="display:flex; align-items: center; cursor:pointer;"
		class="rate_200068_pinned"
		
	
			onclick="window.alert('Please log in first.')">
	<div 
		style="display:table; width:20px; height:20px"
		title=""
		class="i_rate_200068_pinned"
	>
			<img src="/gfx/set_pinned0.png" width=20 height=20>
		</div></div>
				<div style="margin-left:10px; cursor:pointer"
	onclick="toggle_set_button('rate_200068_pinned', 200068, 'pinned', 10);">Pin To Profile</div>	</div>
		  </div></div></div><br><div style="max-width:880px"><div style="min-height:44px;"><p><div style="display:table; margin:0px; padding:0px"><div id="pdiskosgame-0" class="playarea_0" 
			style="width:100%;
			">
		<div id="cart_player_diskosgame-0" style="overflow:hidden; display:; width:740px; 
			max-width:95vw; height:640px; max-height:95vw; background-color:#111">

			<div class="dormant_player" id="cart_player_dormant_diskosgame-0" style="">

				<div style="position:absolute; z-index:20; padding:8px; max-width:740px;">
					<div style="font-size:15pt">
						<a  href="https://www.lexaloffle.com/bbs/?pid=diskosgame#p">diskosgame</a>
					</div>				
					<div style="font-size:11pt; margin-top:4px">
						by <a  href="https://www.lexaloffle.com/bbs/?uid=135342">Damobmafia</a>
					</div>					
				</div>
				
	
				<center><div id="dormant_label_container" style="display:; position:relative; background-color:#000;
									width:640; height:640; max-width:95vw; max-height:95vw; align-items:center;">


					<div style="display:flex; position:absolute; z-index:10; width:100%; height:100%; align-items:center;">
						
						<img style="cursor:pointer; width:80px; height:80px; margin:auto;"
						onClick="activate_p8_player('/play/pico8_0207.js', 'diskosgame-0', '/bbs/cposts/di/diskosgame-0.p8.png', 'cart_player_diskosgame-0', 'cart_player_dormant_diskosgame-0');"
						src="/gfx/play80.png"/>
						
					</div>


					<img src="/bbs/thumbs/pico8_diskosgame-0.png" style="opacity:0.7; width:100%; height:100%; ">

		
				</div></center>
			
			</div> <!-- dormant -->

		</div>
	<div style="display:table; width:100%; background-color:#222; padding-top:2px; padding-bottom:2px">
								<div class=desktop_div style="margin-top:4px;margin-left:8px;float:left;">
								<a href="/bbs/cposts/di/diskosgame-0.p8.png"><img src="/gfx/cart32.png" width=16 height=20></a>
								</div>
								
								<div style="margin-top:6px;margin-left:4px;float:left;">
								<font color=#999 size=1>
								
								<a title="Open Cartridge File" href="/bbs/cposts/di/diskosgame-0.p8.png">Cart</a> #diskosgame-0

								| <span title="2026-11-29 17:52:28" >2026-11-29</span>

			 | 
	<a style="cursor:pointer;" 
	onclick='
 		
 		var el = document.getElementById("cartsrc_diskosgame-0");
 		
 		if (el.style.display == "none")
		{
 			el.style.display = "";
			//print_cart_code("https://www.lexaloffle.com/bbs/cposts/di/diskosgame-0.p8.png", "cartsrc_diskosgame-0");
		}
 		else
 			el.style.display = "none";
 		
		/*
 		microAjax("/bbs/snippet.php?cart_id=diskosgame-0&src=1",
				function (retdata){
					var el = document.getElementById("cartsrc_diskosgame-0");
					el.innerHTML = retdata;
					
				}
			);
		*/
 	'>
 	Code &#9661;</a>
	<span  class=desktop_div >
	|
	<a style="cursor:pointer;" 
	onclick='
 		
 		var el = document.getElementById("cartembed_diskosgame-0");
 		
 		if (el.style.display == "none")
 			el.style.display = "";
 		else
 			el.style.display = "none";
 	'>
 	Embed &#9661;</a>
 	</span> | <span class="desktop_div" style="color:#666">License:</span> <a target=_cc4 href="https://creativecommons.org/licenses/by-nc-sa/4.0/" style="color:#aaa">CC4-BY-NC-SA</a></div>
								
								<div class="desktop_div" style="float:right; margin-right:10px; margin-top:2px">
	<div style="display:flex; align-items: center; cursor:pointer;"
		class="rate_200068_fav"
		
	
			onclick="window.alert('Please log in first.')">
	<div 
		style="display:table; width:20px; height:20px"
		title="Add to your favourites collection"
		class="i_rate_200068_fav"
	>
			<img src="/gfx/set_fav0.png" width=20 height=20>
		</div></div></div>
								<div class="desktop_div" style="float:right; margin-right:10px; margin-top:2px">
	<div style="display:flex; align-items: center; cursor:pointer;"
		class="rate_200068_like"
		
	
			onclick="window.alert('Please log in first.')">
	<div 
		style="display:table; width:20px; height:20px"
		title="Give this post a star"
		class="i_rate_200068_like"
	>
			<img src="/gfx/set_like0.png" width=20 height=20>
		</div><div style="margin-left:4px; margin-right:6px; margin-top:2px; font-size:9pt; color:#999">10</div></div></div>
								
								</font></div></div></div>
 	<div style="max-width:740px; border:0px; margin:0px; padding:0px; background-color:#224; display:none" id="cartsrc_diskosgame-0" >
	
		<iframe  loading="lazy" src="/bbs/snippet.php?cart_id=diskosgame-0&src=1" style="width:100%; height:400px; border:none; overflow:hidden"></iframe>


	</div>
 	
	 	<div style="width:620px; display:none; background-color:#222;" id="cartembed_diskosgame-0">
	
			<div style="padding:8px; display:table; color:#fff; width:100%">
				Copy and paste the snippet below into your HTML.
			</div> 
		
		
		<div style="padding:10px;">
		 	<textarea rows=5 class=lexinput  style="width:580px;height:50px;background-color:#fed;font-size:10pt;"><iframe src="https://www.lexaloffle.com/bbs/widget.php?pid=diskosgame" allowfullscreen width="621" height="513" style="border:none; overflow:hidden"></iframe></textarea>
		</div>
		</div>
 	<br></p>
<p>Welcome to ancient Greece!</p>
<p>You play as a discus thrower who dreams of becoming so skilled, he will throw his discus all the way to Mt. Olympus. Every throw earns coins for the distance you cover. Spend them on gifts from the gods, then throw again, farther each time, until you reach the summit.</p>
<p>Controls</p>
<p>Hold ❎ to wind up, and let go at the top of the swing. Releasing in the green zone gives a perfect release.<br />
Press ❎ again to set your throwing angle.</p>
<p>In flight</p>
<p>⬆️ / ⬇️ tilt the discus.<br />
❎ calls a gust of wind.<br />
🅾️ calls down the Bolt of Zeus (once you've purchased it). It slams you to the ground, then you pops your discus back up to the sky.</p>
<p><a href="/bbs/?pid=200068#p"> <span style="font-size: 16px;"><span style="color: #ffaabb;"> [ Continue Reading.. ] </span></span> </a></p></div><div style="display:table; margin-bottom:8px; margin-top: 8px"><a href="/bbs/?cat=7#tag=incremental"><span class="tag">incremental</span></a> <a href="/bbs/?cat=7#tag=cozy"><span class="tag">cozy</span></a> <a href="/bbs/?cat=7#tag=physics"><span class="tag">physics</span></a> <a href="/bbs/?cat=7#tag=arcade"><span class="tag">arcade</span></a> <a href="/bbs/?cat=7#tag=short"><span class="tag">short</span></a> </div>
			<div class=form_button style="float:left; margin-right:12px; margin-bottom:-10px" 
				onclick="toggle_set_button('rate_200068_like', 200068, 'like', 1);"
			>
				
	<div style="display:flex; align-items: center; cursor:pointer;"
		class="rate_200068_like"
		
	
			onclick="window.alert('Please log in first.')">
	<div 
		style="display:table; width:20px; height:20px"
		title="Give this post a star"
		class="i_rate_200068_like"
	>
			<img src="/gfx/set_like0.png" width=20 height=20>
		</div><div style="margin-left:4px; margin-right:6px; margin-top:2px; font-size:9pt; color:#999">10</div></div>
			</div>
		
			<div class=form_button style="float:left; margin-right:12px; margin-bottom:-10px" 
				onclick="toggle_set_button('rate_200068_fav', 200068, 'fav', 2);"
			>
				
	<div style="display:flex; align-items: center; cursor:pointer;"
		class="rate_200068_fav"
		
	
			onclick="window.alert('Please log in first.')">
	<div 
		style="display:table; width:20px; height:20px"
		title="Add to your favourites collection"
		class="i_rate_200068_fav"
	>
			<img src="/gfx/set_fav0.png" width=20 height=20>
		</div></div>
			</div>
		<a href="/bbs/?tid=160819#comments">
			<div class=form_button style="float:left; margin-right:12px; margin-bottom:-10px" >
				<img src="/gfx/i_discuss1.png" style="width:18px; height:16px; margin-right:8px; padding-top:2px; margin-bottom:-2px">
				5 comments
			</div>
		</a>
		<a href="/bbs/?uid=41268" title="bigjus" style="height:40px">
						<img loading="lazy"  src="/bimg/pi/pi20.png" class=avatar_tiny style="float:left; width:32px; height:32px; margin-right:4px; margin-top:14px;"></a><a href="/bbs/?uid=134318" title="gelliotcrane" style="height:40px">
						<img loading="lazy"  src="/bimg/pi/pi14.png" class=avatar_tiny style="float:left; width:32px; height:32px; margin-right:4px; margin-top:14px;"></a><a href="/bbs/?uid=14590" title="2bitchuck" style="height:40px">
						<img loading="lazy"  src="/media/14590/2_2bitchuck.png" class=avatar_tiny style="float:left; width:32px; height:32px; margin-right:4px; margin-top:14px;"></a><a href="/bbs/?uid=134193" title="Observer2000" style="height:40px">
						<img loading="lazy"  src="/media/134193/pico 8 pfp ver.png" class=avatar_tiny style="float:left; width:32px; height:32px; margin-right:4px; margin-top:14px;"></a><a href="/bbs/?uid=156524" title="JTTM" style="height:40px">
						<img loading="lazy"  src="/media/156524/11314142.jpg" class=avatar_tiny style="float:left; width:32px; height:32px; margin-right:4px; margin-top:14px;"></a></div></div></div></div></div><br><div style="width:100%; height:1px; background-color:#555; margin-bottom:10px"></div><div style="display:block; width:100%; max-width:100%;
			padding-bottom:0px;  margin-bottom:0px; margin-bottom:-16px; padding-bottom:0px "><div id=p style="padding:8px; display:block;"><div id=p200055 style="display:flex; 
		min-width:240px; margin-bottom:16px; 
		"><div class="desktop_div"
			style=" margin-right:16px; padding-top:6px; min-width:72px; padding-right:8px; ">
			<center><a href=/bbs/?uid=138079><img class=avatar width=64 height=64 src="/bimg/pi/pi31.png">
			<br>
		</a><div style="min-width:54px; max-width:66px; display:table"></div> 
			</center>
			</div><div style="width:100%;"><div style="display:flex; width:100%; justify-content: space-between;"><div><div style="font-size:32px; color:#ccc;"><a href="/bbs/?tid=160815">En Pico!</a></div><div style="display:table;color:#49f;font-size:10pt">
	<a href="/bbs/?uid=138079"><b style="color:#fff;font-size:12pt">Skully22</b></a>
	 &#8226; <a class="mobile_div" title="2026-11-29 10:07   *edited 2026-11-29 12:11" href="/bbs/?pid=200055#p" style="color:#f8a">2026-11-29*</a><a class="desktop_div" title="2026-11-29 10:07   *edited 2026-11-29 12:11" href="/bbs/?pid=200055#p" style="color:#f8a">2026-11-29 10:07*</a> &#8226; <div class=breadcrumbs style="display:inline; margin-left:0px; margin-top:4px"><div class=desktop_div><a href="/bbs">BBS</a>></div><a href="/bbs/?cat=7"> PICO-8</a>><a href="/bbs/?cat=7#sub=2"style="color:#fff">Cartridges</a></div></div></div><div style="max-width:64px; margin-left:4px"><div style="display:table; min-width:48px; min-height:48px">
		<div style=" margin:2px; background-color:#444;"><center>
				<div style="padding:8px; padding-left:8px; padding-right:8px;
					background-color:#444; display:table; cursor:pointer;
					"
				onClick="
					el1 = document.getElementById('set_extra_200055');
					if (toggle_visible(el1))
						install_dismisser(el1);
				">
					<img src="/gfx/top_drop.png" style="min-width:12px">
				</div> </center>  
		</div>
	
		</div>
	</div></div>
		<div id="set_extra_200055" style="display:none; float:right; width:288px; position:relative; top:34px; left:34px;
		"  >
		<div style=" padding:8px; background-color:#444;
			position:absolute; width:288px; 
			z-index: 300;
			box-shadow: -14px 14px 16px rgba(0.2, 0.0, 0.4, 0.1);
			"><div style="  margin:2px;">
			<div style="padding:4px; display:flex; background-color:#444;">
	<div style="display:flex; align-items: center; cursor:pointer;"
		class="rate_200055_watch"
		
	
			onclick="window.alert('Please log in first.')">
	<div 
		style="display:table; width:20px; height:20px"
		title=""
		class="i_rate_200055_watch"
	>
			<img src="/gfx/set_watch0.png" width=20 height=20>
		</div></div>
				<div style="margin-left:10px; cursor:pointer"
	onclick="toggle_set_button('rate_200055_watch', 200055, 'watch', 12);">Subscribe to this Thread<br><span style="color:#999;font-size:9pt">
			(Receive email notifications)</span></div>	</div>
		  </div><div style="  margin:2px;">
			<div style="padding:4px; display:flex; background-color:#444;">
	<div style="display:flex; align-items: center; cursor:pointer;"
		class="rate_200055_pinned"
		
	
			onclick="window.alert('Please log in first.')">
	<div 
		style="display:table; width:20px; height:20px"
		title=""
		class="i_rate_200055_pinned"
	>
			<img src="/gfx/set_pinned0.png" width=20 height=20>
		</div></div>
				<div style="margin-left:10px; cursor:pointer"
	onclick="toggle_set_button('rate_200055_pinned', 200055, 'pinned', 10);">Pin To Profile</div>	</div>
		  </div></div></div><br><div style="max-width:880px"><div style="min-height:44px;"><p><div style="display:table; margin:0px; padding:0px"><div id="psabre_menu-3" class="playarea_0" 
			style="width:100%;
			">
		<div id="cart_player_sabre_menu-3" style="overflow:hidden; display:; width:740px; 
			max-width:95vw; height:640px; max-height:95vw; background-color:#111">

			<div class="dormant_player" id="cart_player_dormant_sabre_menu-3" style="">

				<div style="position:absolute; z-index:20; padding:8px; max-width:740px;">
					<div style="font-size:15pt">
						<a  href="https://www.lexaloffle.com/bbs/?pid=sabre_menu#p">sabre_menu</a>
					</div>				
					<div style="font-size:11pt; margin-top:4px">
						by <a  href="https://www.lexaloffle.com/bbs/?uid=138079">Skully22</a>
					</div>					
				</div>
				
	
				<center><div id="dormant_label_container" style="display:; position:relative; background-color:#000;
									width:640; height:640; max-width:95vw; max-height:95vw; align-items:center;">


					<div style="display:flex; position:absolute; z-index:10; width:100%; height:100%; align-items:center;">
						
						<img style="cursor:pointer; width:80px; height:80px; margin:auto;"
						onClick="activate_p8_player('/play/pico8_0207.js', 'sabre_menu-3', '/bbs/cposts/sa/sabre_menu-3.p8.png', 'cart_player_sabre_menu-3', 'cart_player_dormant_sabre_menu-3');"
						src="/gfx/play80.png"/>
						
					</div>


					<img src="/bbs/thumbs/pico8_sabre_menu-3.png" style="opacity:0.7; width:100%; height:100%; ">

		
				</div></center>
			
			</div> <!-- dormant -->

		</div>
	<div style="display:table; width:100%; background-color:#222; padding-top:2px; padding-bottom:2px">
								<div class=desktop_div style="margin-top:4px;margin-left:8px;float:left;">
								<a href="/bbs/cposts/sa/sabre_menu-3.p8.png"><img src="/gfx/cart32.png" width=16 height=20></a>
								</div>
								
								<div style="margin-top:6px;margin-left:4px;float:left;">
								<font color=#999 size=1>
								
								<a title="Open Cartridge File" href="/bbs/cposts/sa/sabre_menu-3.p8.png">Cart</a> #sabre_menu-3

								| <span title="2026-11-28 14:31:30" >2026-11-28</span>

			 | 
	<a style="cursor:pointer;" 
	onclick='
 		
 		var el = document.getElementById("cartsrc_sabre_menu-3");
 		
 		if (el.style.display == "none")
		{
 			el.style.display = "";
			//print_cart_code("https://www.lexaloffle.com/bbs/cposts/sa/sabre_menu-3.p8.png", "cartsrc_sabre_menu-3");
		}
 		else
 			el.style.display = "none";
 		
		/*
 		microAjax("/bbs/snippet.php?cart_id=sabre_menu-3&src=1",
				function (retdata){
					var el = document.getElementById("cartsrc_sabre_menu-3");
					el.innerHTML = retdata;
					
				}
			);
		*/
 	'>
 	Code &#9661;</a>
	<span  class=desktop_div >
	|
	<a style="cursor:pointer;" 
	onclick='
 		
 		var el = document.getElementById("cartembed_sabre_menu-3");
 		
 		if (el.style.display == "none")
 			el.style.display = "";
 		else
 			el.style.display = "none";
 	'>
 	Embed &#9661;</a>
 	</span> | <span class="desktop_div" style="color:#666">License:</span> <a target=_cc4 href="https://creativecommons.org/licenses/by-nc-sa/4.0/" style="color:#aaa">CC4-BY-NC-SA</a></div>
								
								<div class="desktop_div" style="float:right; margin-right:10px; margin-top:2px">
	<div style="display:flex; align-items: center; cursor:pointer;"
		class="rate_200055_fav"
		
	
			onclick="window.alert('Please log in first.')">
	<div 
		style="display:table; width:20px; height:20px"
		title="Add to your favourites collection"
		class="i_rate_200055_fav"
	>
			<img src="/gfx/set_fav0.png" width=20 height=20>
		</div></div></div>
								<div class="desktop_div" style="float:right; margin-right:10px; margin-top:2px">
	<div style="display:flex; align-items: center; cursor:pointer;"
		class="rate_200055_like"
		
	
			onclick="window.alert('Please log in first.')">
	<div 
		style="display:table; width:20px; height:20px"
		title="Give this post a star"
		class="i_rate_200055_like"
	>
			<img src="/gfx/set_like0.png" width=20 height=20>
		</div><div style="margin-left:4px; margin-right:6px; margin-top:2px; font-size:9pt; color:#999">7</div></div></div>
								
								</font></div></div></div>
 	<div style="max-width:740px; border:0px; margin:0px; padding:0px; background-color:#224; display:none" id="cartsrc_sabre_menu-3" >
	
		<iframe  loading="lazy" src="/bbs/snippet.php?cart_id=sabre_menu-3&src=1" style="width:100%; height:400px; border:none; overflow:hidden"></iframe>


	</div>
 	
	 	<div style="width:620px; display:none; background-color:#222;" id="cartembed_sabre_menu-3">
	
			<div style="padding:8px; display:table; color:#fff; width:100%">
				Copy and paste the snippet below into your HTML.
			</div> 
		
		
		<div style="padding:10px;">
		 	<textarea rows=5 class=lexinput  style="width:580px;height:50px;background-color:#fed;font-size:10pt;"><iframe src="https://www.lexaloffle.com/bbs/widget.php?pid=sabre_menu" allowfullscreen width="621" height="513" style="border:none; overflow:hidden"></iframe></textarea>
		</div>
		</div>
 	<br></p>
<h1>EN PICO</h1>
<p><em>A treatise on the science of defence</em></p>
<p>A saber duel in filled-polygon 3D on a ship's deck at sunset, built on historical fencing (HEMA). The mouse is your blade: guards, cuts, parries, thrusts and draws are yours to make. Wounds stay and bleed, the deck keeps the stains, and your opponent fences back.</p>
<p><strong>MOUSE + KEYBOARD REQUIRED</strong></p>
<img loading="lazy" style="margin-bottom:16px" border=0 src="/media/138079/28_book.gif" alt="" />
<ul>
<li><strong>The duel</strong> - salute, then face the Duellist. Hold your guard, read his feints, punish his misses. Beaten, he may yield; so may you.</li>
<li><strong>The arena</strong> - endless one-life duels against ever sharper challengers. Your best streak is kept.</li>
<li><strong>The salle</strong> - twelve lessons with the fencing master, from your first guard to the graduation bout.</li>
</ul>
<p><a href="/bbs/?pid=200055#p"> <span style="font-size: 16px;"><span style="color: #ffaabb;"> [ Continue Reading.. ] </span></span> </a></p></div><div style="display:table; margin-bottom:8px; margin-top: 8px"><a href="/bbs/?cat=7#tag=action"><span class="tag">action</span></a> <a href="/bbs/?cat=7#tag=arcade"><span class="tag">arcade</span></a> <a href="/bbs/?cat=7#tag=3d"><span class="tag">3d</span></a> <a href="/bbs/?cat=7#tag=pirates"><span class="tag">pirates</span></a> <a href="/bbs/?cat=7#tag=simulator"><span class="tag">simulator</span></a> <a href="/bbs/?cat=7#tag=fencing"><span class="tag">fencing</span></a> <a href="/bbs/?cat=7#tag=combat"><span class="tag">combat</span></a> </div>
			<div class=form_button style="float:left; margin-right:12px; margin-bottom:-10px" 
				onclick="toggle_set_button('rate_200055_like', 200055, 'like', 1);"
			>
				
	<div style="display:flex; align-items: center; cursor:pointer;"
		class="rate_200055_like"
		
	
			onclick="window.alert('Please log in first.')">
	<div 
		style="display:table; width:20px; height:20px"
		title="Give this post a star"
		class="i_rate_200055_like"
	>
			<img src="/gfx/set_like0.png" width=20 height=20>
		</div><div style="margin-left:4px; margin-right:6px; margin-top:2px; font-size:9pt; color:#999">7</div></div>
			</div>
		
			<div class=form_button style="float:left; margin-right:12px; margin-bottom:-10px" 
				onclick="toggle_set_button('rate_200055_fav', 200055, 'fav', 2);"
			>
				
	<div style="display:flex; align-items: center; cursor:pointer;"
		class="rate_200055_fav"
		
	
			onclick="window.alert('Please log in first.')">
	<div 
		style="display:table; width:20px; height:20px"
		title="Add to your favourites collection"
		class="i_rate_200055_fav"
	>
			<img src="/gfx/set_fav0.png" width=20 height=20>
		</div></div>
			</div>
		<a href="/bbs/?tid=160815#comments">
			<div class=form_button style="float:left; margin-right:12px; margin-bottom:-10px" >
				<img src="/gfx/i_discuss1.png" style="width:18px; height:16px; margin-right:8px; padding-top:2px; margin-bottom:-2px">
				1 comment
			</div>
		</a>
		<a href="/bbs/?uid=134638" title="RonRon" style="height:40px">
						<img loading="lazy"  src="/bimg/pi/pi14.png" class=avatar_tiny style="float:left; width:32px; height:32px; margin-right:4px; margin-top:14px;"></a></div></div></div></div></div><br><div style="width:100%; height:1px; background-color:#555; margin-bottom:10px"></div><div style="display:block; width:100%; max-width:100%;
			padding-bottom:0px;  margin-bottom:0px; margin-bottom:-16px; padding-bottom:0px "><div id=p style="padding:8px; display:block;"><div id=p200050 style="display:flex; 
		min-width:240px; margin-bottom:16px; 
		"><div class="desktop_div"
			style=" margin-right:16px; padding-top:6px; min-width:72px; padding-right:8px; ">
			<center><a href=/bbs/?uid=156758><img class=avatar width=64 height=64 src="/bimg/pi/pi22.png">
			<br>
		</a><div style="min-width:54px; max-width:66px; display:table"></div> 
			</center>
			</div><div style="width:100%;"><div style="display:flex; width:100%; justify-content: space-between;"><div><div style="font-size:32px; color:#ccc;"><a href="/bbs/?tid=160813">Moki Game</a></div><div style="display:table;color:#49f;font-size:10pt">
	<a href="/bbs/?uid=156758"><b style="color:#fff;font-size:12pt">rigoo</b></a>
	 &#8226; <a class="mobile_div" title="2026-11-29 03:50   *edited 2026-11-29 03:51" href="/bbs/?pid=200050#p" style="color:#f8a">2026-11-29*</a><a class="desktop_div" title="2026-11-29 03:50   *edited 2026-11-29 03:51" href="/bbs/?pid=200050#p" style="color:#f8a">2026-11-29 03:50*</a> &#8226; <div class=breadcrumbs style="display:inline; margin-left:0px; margin-top:4px"><div class=desktop_div><a href="/bbs">BBS</a>></div><a href="/bbs/?cat=7"> PICO-8</a>><a href="/bbs/?cat=7#sub=2"style="color:#fff">Cartridges</a></div></div></div><div style="max-width:64px; margin-left:4px"><div style="display:table; min-width:48px; min-height:48px">
		<div style=" margin:2px; background-color:#444;"><center>
				<div style="padding:8px; padding-left:8px; padding-right:8px;
					background-color:#444; display:table; cursor:pointer;
					"
				onClick="
					el1 = document.getElementById('set_extra_200050');
					if (toggle_visible(el1))
						install_dismisser(el1);
				">
					<img src="/gfx/top_drop.png" style="min-width:12px">
				</div> </center>  
		</div>
	
		</div>
	</div></div>
		<div id="set_extra_200050" style="display:none; float:right; width:288px; position:relative; top:34px; left:34px;
		"  >
		<div style=" padding:8px; background-color:#444;
			position:absolute; width:288px; 
			z-index: 300;
			box-shadow: -14px 14px 16px rgba(0.2, 0.0, 0.4, 0.1);
			"><div style="  margin:2px;">
			<div style="padding:4px; display:flex; background-color:#444;">
	<div style="display:flex; align-items: center; cursor:pointer;"
		class="rate_200050_watch"
		
	
			onclick="window.alert('Please log in first.')">
	<div 
		style="display:table; width:20px; height:20px"
		title=""
		class="i_rate_200050_watch"
	>
			<img src="/gfx/set_watch0.png" width=20 height=20>
		</div></div>
				<div style="margin-left:10px; cursor:pointer"
	onclick="toggle_set_button('rate_200050_watch', 200050, 'watch', 12);">Subscribe to this Thread<br><span style="color:#999;font-size:9pt">
			(Receive email notifications)</span></div>	</div>
		  </div><div style="  margin:2px;">
			<div style="padding:4px; display:flex; background-color:#444;">
	<div style="display:flex; align-items: center; cursor:pointer;"
		class="rate_200050_pinned"
		
	
			onclick="window.alert('Please log in first.')">
	<div 
		style="display:table; width:20px; height:20px"
		title=""
		class="i_rate_200050_pinned"
	>
			<img src="/gfx/set_pinned0.png" width=20 height=20>
		</div></div>
				<div style="margin-left:10px; cursor:pointer"
	onclick="toggle_set_button('rate_200050_pinned', 200050, 'pinned', 10);">Pin To Profile</div>	</div>
		  </div></div></div><br><div style="max-width:880px"><div style="min-height:44px;"><p><div style="display:table; margin:0px; padding:0px"><div id="pmokigame-0" class="playarea_0" 
			style="width:100%;
			">
		<div id="cart_player_mokigame-0" style="overflow:hidden; display:; width:740px; 
			max-width:95vw; height:640px; max-height:95vw; background-color:#111">

			<div class="dormant_player" id="cart_player_dormant_mokigame-0" style="">

				<div style="position:absolute; z-index:20; padding:8px; max-width:740px;">
					<div style="font-size:15pt">
						<a  href="https://www.lexaloffle.com/bbs/?pid=mokigame#p">mokigame</a>
					</div>				
					<div style="font-size:11pt; margin-top:4px">
						by <a  href="https://www.lexaloffle.com/bbs/?uid=156758">rigoo</a>
					</div>					
				</div>
				
	
				<center><div id="dormant_label_container" style="display:; position:relative; background-color:#000;
									width:640; height:640; max-width:95vw; max-height:95vw; align-items:center;">


					<div style="display:flex; position:absolute; z-index:10; width:100%; height:100%; align-items:center;">
						
						<img style="cursor:pointer; width:80px; height:80px; margin:auto;"
						onClick="activate_p8_player('/play/pico8_0207.js', 'mokigame-0', '/bbs/cposts/mo/mokigame-0.p8.png', 'cart_player_mokigame-0', 'cart_player_dormant_mokigame-0');"
						src="/gfx/play80.png"/>
						
					</div>


					<img src="/bbs/thumbs/pico8_mokigame-0.png" style="opacity:0.7; width:100%; height:100%; ">

		
				</div></center>
			
			</div> <!-- dormant -->

		</div>
	<div style="display:table; width:100%; background-color:#222; padding-top:2px; padding-bottom:2px">
								<div class=desktop_div style="margin-top:4px;margin-left:8px;float:left;">
								<a href="/bbs/cposts/mo/mokigame-0.p8.png"><img src="/gfx/cart32.png" width=16 height=20></a>
								</div>
								
								<div style="margin-top:6px;margin-left:4px;float:left;">
								<font color=#999 size=1>
								
								<a title="Open Cartridge File" href="/bbs/cposts/mo/mokigame-0.p8.png">Cart</a> #mokigame-0

								| <span title="2026-11-29 03:48:12" >2026-11-29</span>

			 | 
	<a style="cursor:pointer;" 
	onclick='
 		
 		var el = document.getElementById("cartsrc_mokigame-0");
 		
 		if (el.style.display == "none")
		{
 			el.style.display = "";
			//print_cart_code("https://www.lexaloffle.com/bbs/cposts/mo/mokigame-0.p8.png", "cartsrc_mokigame-0");
		}
 		else
 			el.style.display = "none";
 		
		/*
 		microAjax("/bbs/snippet.php?cart_id=mokigame-0&src=1",
				function (retdata){
					var el = document.getElementById("cartsrc_mokigame-0");
					el.innerHTML = retdata;
					
				}
			);
		*/
 	'>
 	Code &#9661;</a>
	<span  class=desktop_div >
	|
	<a style="cursor:pointer;" 
	onclick='
 		
 		var el = document.getElementById("cartembed_mokigame-0");
 		
 		if (el.style.display == "none")
 			el.style.display = "";
 		else
 			el.style.display = "none";
 	'>
 	Embed &#9661;</a>
 	</span> | <span class="desktop_div" style="color:#666">License:</span> <a target=_cc4 href="https://creativecommons.org/licenses/by-nc-sa/4.0/" style="color:#aaa">CC4-BY-NC-SA</a></div>
								
								<div class="desktop_div" style="float:right; margin-right:10px; margin-top:2px">
	<div style="display:flex; align-items: center; cursor:pointer;"
		class="rate_200050_fav"
		
	
			onclick="window.alert('Please log in first.')">
	<div 
		style="display:table; width:20px; height:20px"
		title="Add to your favourites collection"
		class="i_rate_200050_fav"
	>
			<img src="/gfx/set_fav0.png" width=20 height=20>
		</div></div></div>
								<div class="desktop_div" style="float:right; margin-right:10px; margin-top:2px">
	<div style="display:flex; align-items: center; cursor:pointer;"
		class="rate_200050_like"
		
	
			onclick="window.alert('Please log in first.')">
	<div 
		style="display:table; width:20px; height:20px"
		title="Give this post a star"
		class="i_rate_200050_like"
	>
			<img src="/gfx/set_like0.png" width=20 height=20>
		</div><div style="margin-left:4px; margin-right:6px; margin-top:2px; font-size:9pt; color:#999">2</div></div></div>
								
								</font></div></div></div>
 	<div style="max-width:740px; border:0px; margin:0px; padding:0px; background-color:#224; display:none" id="cartsrc_mokigame-0" >
	
		<iframe  loading="lazy" src="/bbs/snippet.php?cart_id=mokigame-0&src=1" style="width:100%; height:400px; border:none; overflow:hidden"></iframe>


	</div>
 	
	 	<div style="width:620px; display:none; background-color:#222;" id="cartembed_mokigame-0">
	
			<div style="padding:8px; display:table; color:#fff; width:100%">
				Copy and paste the snippet below into your HTML.
			</div> 
		
		
		<div style="padding:10px;">
		 	<textarea rows=5 class=lexinput  style="width:580px;height:50px;background-color:#fed;font-size:10pt;"><iframe src="https://www.lexaloffle.com/bbs/widget.php?pid=mokigame" allowfullscreen width="621" height="513" style="border:none; overflow:hidden"></iframe></textarea>
		</div>
		</div>
 	<br></p>
<p>Hello! This is my first game. It's called Moki, it is a simple platformer inspired by a certain famous arcade game..<br />
There's just 12 levels, and can be beaten in about 5 minutes. Hope you can play and enjoy it. </p>
<p>You can jump with O and run with X. You can also wall jump if you are touching a wall and press O.</p></div><div style="display:table; margin-bottom:8px; margin-top: 8px"><a href="/bbs/?cat=7#tag=platformer"><span class="tag">platformer</span></a> </div>
			<div class=form_button style="float:left; margin-right:12px; margin-bottom:-10px" 
				onclick="toggle_set_button('rate_200050_like', 200050, 'like', 1);"
			>
				
	<div style="display:flex; align-items: center; cursor:pointer;"
		class="rate_200050_like"
		
	
			onclick="window.alert('Please log in first.')">
	<div 
		style="display:table; width:20px; height:20px"
		title="Give this post a star"
		class="i_rate_200050_like"
	>
			<img src="/gfx/set_like0.png" width=20 height=20>
		</div><div style="margin-left:4px; margin-right:6px; margin-top:2px; font-size:9pt; color:#999">2</div></div>
			</div>
		
			<div class=form_button style="float:left; margin-right:12px; margin-bottom:-10px" 
				onclick="toggle_set_button('rate_200050_fav', 200050, 'fav', 2);"
			>
				
	<div style="display:flex; align-items: center; cursor:pointer;"
		class="rate_200050_fav"
		
	
			onclick="window.alert('Please log in first.')">
	<div 
		style="display:table; width:20px; height:20px"
		title="Add to your favourites collection"
		class="i_rate_200050_fav"
	>
			<img src="/gfx/set_fav0.png" width=20 height=20>
		</div></div>
			</div>
		<a href="/bbs/?tid=160813#comments">
			<div class=form_button style="float:left; margin-right:12px; margin-bottom:-10px" >
				<img src="/gfx/i_discuss1.png" style="width:18px; height:16px; margin-right:8px; padding-top:2px; margin-bottom:-2px">
				0 comments
			</div>
		</a>
		</div></div></div></div></div><br><div style="width:100%; height:1px; background-color:#555; margin-bottom:10px"></div><div style="display:block; width:100%; max-width:100%;
			padding-bottom:0px;  margin-bottom:0px; margin-bottom:-16px; padding-bottom:0px "><div id=p style="padding:8px; display:block;"><div id=p200041 style="display:flex; 
		min-width:240px; margin-bottom:16px; 
		"><div class="desktop_div"
			style=" margin-right:16px; padding-top:6px; min-width:72px; padding-right:8px; ">
			<center><a href=/bbs/?uid=19143><img class=avatar width=64 height=64 src="/media/19143/brain.gif">
			<br>
		</a><div style="min-width:54px; max-width:66px; display:table"><a target=_home href="https://braininabowl.com" class=social_button>
	<img src="/gfx/so_home.png" width=16 height=16 
		style="float:left; margin-left:4px; margin-top:0px; margin-bottom:4px">
	</a><a target=_mastodon href="https://braininabowl@mastodon.gamedev.place" class=social_button>
	<img src="/gfx/so_mastodon.png" width=16 height=16 
		style="float:left; margin-left:4px; margin-top:0px; margin-bottom:4px">
	</a><a target=_itch href="https://braininabowl.itch.io/" class=social_button>
	<img src="/gfx/so_itch.png" width=16 height=16 
		style="float:left; margin-left:4px; margin-top:0px; margin-bottom:4px">
	</a></div> 
			</center>
			</div><div style="width:100%;"><div style="display:flex; width:100%; justify-content: space-between;"><div><div style="font-size:32px; color:#ccc;"><a href="/bbs/?tid=160806">Bridgton Bleak</a></div><div style="display:table;color:#49f;font-size:10pt">
	<a href="/bbs/?uid=19143"><b style="color:#fff;font-size:12pt">Brain_in_a_Bowl</b></a>
	 &#8226; <a class="mobile_div" title="2026-11-29 01:20   *edited 2026-11-29 22:00" href="/bbs/?pid=200041#p" style="color:#f8a">2026-11-29*</a><a class="desktop_div" title="2026-11-29 01:20   *edited 2026-11-29 22:00" href="/bbs/?pid=200041#p" style="color:#f8a">2026-11-29 01:20*</a> &#8226; <div class=breadcrumbs style="display:inline; margin-left:0px; margin-top:4px"><div class=desktop_div><a href="/bbs">BBS</a>></div><a href="/bbs/?cat=7"> PICO-8</a>><a href="/bbs/?cat=7#sub=2"style="color:#fff">Cartridges</a></div></div></div><div style="max-width:64px; margin-left:4px"><div style="display:table; min-width:48px; min-height:48px">
		<div style=" margin:2px; background-color:#444;"><center>
				<div style="padding:8px; padding-left:8px; padding-right:8px;
					background-color:#444; display:table; cursor:pointer;
					"
				onClick="
					el1 = document.getElementById('set_extra_200041');
					if (toggle_visible(el1))
						install_dismisser(el1);
				">
					<img src="/gfx/top_drop.png" style="min-width:12px">
				</div> </center>  
		</div>
	
		</div>
	</div></div>
		<div id="set_extra_200041" style="display:none; float:right; width:288px; position:relative; top:34px; left:34px;
		"  >
		<div style=" padding:8px; background-color:#444;
			position:absolute; width:288px; 
			z-index: 300;
			box-shadow: -14px 14px 16px rgba(0.2, 0.0, 0.4, 0.1);
			"><div style="  margin:2px;">
			<div style="padding:4px; display:flex; background-color:#444;">
	<div style="display:flex; align-items: center; cursor:pointer;"
		class="rate_200041_watch"
		
	
			onclick="window.alert('Please log in first.')">
	<div 
		style="display:table; width:20px; height:20px"
		title=""
		class="i_rate_200041_watch"
	>
			<img src="/gfx/set_watch0.png" width=20 height=20>
		</div></div>
				<div style="margin-left:10px; cursor:pointer"
	onclick="toggle_set_button('rate_200041_watch', 200041, 'watch', 12);">Subscribe to this Thread<br><span style="color:#999;font-size:9pt">
			(Receive email notifications)</span></div>	</div>
		  </div><div style="  margin:2px;">
			<div style="padding:4px; display:flex; background-color:#444;">
	<div style="display:flex; align-items: center; cursor:pointer;"
		class="rate_200041_pinned"
		
	
			onclick="window.alert('Please log in first.')">
	<div 
		style="display:table; width:20px; height:20px"
		title=""
		class="i_rate_200041_pinned"
	>
			<img src="/gfx/set_pinned0.png" width=20 height=20>
		</div></div>
				<div style="margin-left:10px; cursor:pointer"
	onclick="toggle_set_button('rate_200041_pinned', 200041, 'pinned', 10);">Pin To Profile</div>	</div>
		  </div></div></div><br><div style="max-width:880px"><div style="min-height:44px;"><p><div style="display:table; margin:0px; padding:0px"><div id="pbiab_bridgtonbleak_01-1" class="playarea_0" 
			style="width:100%;
			">
		<div id="cart_player_biab_bridgtonbleak_01-1" style="overflow:hidden; display:; width:740px; 
			max-width:95vw; height:640px; max-height:95vw; background-color:#111">

			<div class="dormant_player" id="cart_player_dormant_biab_bridgtonbleak_01-1" style="">

				<div style="position:absolute; z-index:20; padding:8px; max-width:740px;">
					<div style="font-size:15pt">
						<a  href="https://www.lexaloffle.com/bbs/?pid=biab_bridgtonbleak_01#p">biab_bridgtonbleak_01</a>
					</div>				
					<div style="font-size:11pt; margin-top:4px">
						by <a  href="https://www.lexaloffle.com/bbs/?uid=19143">Brain_in_a_Bowl</a>
					</div>					
				</div>
				
	
				<center><div id="dormant_label_container" style="display:; position:relative; background-color:#000;
									width:640; height:640; max-width:95vw; max-height:95vw; align-items:center;">


					<div style="display:flex; position:absolute; z-index:10; width:100%; height:100%; align-items:center;">
						
						<img style="cursor:pointer; width:80px; height:80px; margin:auto;"
						onClick="activate_p8_player('/play/pico8_0207.js', 'biab_bridgtonbleak_01-1', '/bbs/cposts/bi/biab_bridgtonbleak_01-1.p8.png', 'cart_player_biab_bridgtonbleak_01-1', 'cart_player_dormant_biab_bridgtonbleak_01-1');"
						src="/gfx/play80.png"/>
						
					</div>


					<img src="/bbs/thumbs/pico8_biab_bridgtonbleak_01-1.png" style="opacity:0.7; width:100%; height:100%; ">

		
				</div></center>
			
			</div> <!-- dormant -->

		</div>
	<div style="display:table; width:100%; background-color:#222; padding-top:2px; padding-bottom:2px">
								<div class=desktop_div style="margin-top:4px;margin-left:8px;float:left;">
								<a href="/bbs/cposts/bi/biab_bridgtonbleak_01-1.p8.png"><img src="/gfx/cart32.png" width=16 height=20></a>
								</div>
								
								<div style="margin-top:6px;margin-left:4px;float:left;">
								<font color=#999 size=1>
								
								<a title="Open Cartridge File" href="/bbs/cposts/bi/biab_bridgtonbleak_01-1.p8.png">Cart</a> #biab_bridgtonbleak_01-1

								| <span title="2026-11-29 22:00:17" >2026-11-29</span>

			 | 
	<a style="cursor:pointer;" 
	onclick='
 		
 		var el = document.getElementById("cartsrc_biab_bridgtonbleak_01-1");
 		
 		if (el.style.display == "none")
		{
 			el.style.display = "";
			//print_cart_code("https://www.lexaloffle.com/bbs/cposts/bi/biab_bridgtonbleak_01-1.p8.png", "cartsrc_biab_bridgtonbleak_01-1");
		}
 		else
 			el.style.display = "none";
 		
		/*
 		microAjax("/bbs/snippet.php?cart_id=biab_bridgtonbleak_01-1&src=1",
				function (retdata){
					var el = document.getElementById("cartsrc_biab_bridgtonbleak_01-1");
					el.innerHTML = retdata;
					
				}
			);
		*/
 	'>
 	Code &#9661;</a>
	<span  class=desktop_div >
	|
	<a style="cursor:pointer;" 
	onclick='
 		
 		var el = document.getElementById("cartembed_biab_bridgtonbleak_01-1");
 		
 		if (el.style.display == "none")
 			el.style.display = "";
 		else
 			el.style.display = "none";
 	'>
 	Embed &#9661;</a>
 	</span> | <span class="desktop_div" style="color:#666">License:</span> <a target=_cc4 href="https://creativecommons.org/licenses/by-nc-sa/4.0/" style="color:#aaa">CC4-BY-NC-SA</a></div>
								
								<div class="desktop_div" style="float:right; margin-right:10px; margin-top:2px">
	<div style="display:flex; align-items: center; cursor:pointer;"
		class="rate_200041_fav"
		
	
			onclick="window.alert('Please log in first.')">
	<div 
		style="display:table; width:20px; height:20px"
		title="Add to your favourites collection"
		class="i_rate_200041_fav"
	>
			<img src="/gfx/set_fav0.png" width=20 height=20>
		</div></div></div>
								<div class="desktop_div" style="float:right; margin-right:10px; margin-top:2px">
	<div style="display:flex; align-items: center; cursor:pointer;"
		class="rate_200041_like"
		
	
			onclick="window.alert('Please log in first.')">
	<div 
		style="display:table; width:20px; height:20px"
		title="Give this post a star"
		class="i_rate_200041_like"
	>
			<img src="/gfx/set_like0.png" width=20 height=20>
		</div><div style="margin-left:4px; margin-right:6px; margin-top:2px; font-size:9pt; color:#999">4</div></div></div>
								
								</font></div></div></div>
 	<div style="max-width:740px; border:0px; margin:0px; padding:0px; background-color:#224; display:none" id="cartsrc_biab_bridgtonbleak_01-1" >
	
		<iframe  loading="lazy" src="/bbs/snippet.php?cart_id=biab_bridgtonbleak_01-1&src=1" style="width:100%; height:400px; border:none; overflow:hidden"></iframe>


	</div>
 	
	 	<div style="width:620px; display:none; background-color:#222;" id="cartembed_biab_bridgtonbleak_01-1">
	
			<div style="padding:8px; display:table; color:#fff; width:100%">
				Copy and paste the snippet below into your HTML.
			</div> 
		
				<div style="padding:8px; display:table; color:#fab;">
					Note: This cartridge's settings do not allow embedded playback. A [Play at lexaloffle] link will be included instead.
				</div>
			
		
		<div style="padding:10px;">
		 	<textarea rows=5 class=lexinput  style="width:580px;height:50px;background-color:#fed;font-size:10pt;"><iframe src="https://www.lexaloffle.com/bbs/widget.php?pid=biab_bridgtonbleak_01" allowfullscreen width="621" height="513" style="border:none; overflow:hidden"></iframe></textarea>
		</div>
		</div>
 	<br></p>
<p>A procedurally generated short horror exploration game for the <a href="https://itch.io/jam/picostevemo-4">PiCoSteveMo 4</a> gamejam. Based on the story &quot;The Mist&quot; by Steven King, this is a bit of Dark Souls, a bit of Silent Hill, a bit of Shin Migami Tensei: Strange Journey, and a bit of a mess.</p>
<p><strong>Controls:</strong><br />
<em>Menus</em><br />
Up/down to select<br />
X to confirm</p>
<p><em>Combat</em><br />
Left/right to dodge<br />
X to attack<br />
Hold Z to block<br />
Tap Z just before an attack hits to parry</p>
<p>All actions except parrying cost stamina. Stamina will automatically regenerate.</p>
<p><strong>Credits:</strong><br />
Based on a story by Steven King<br />
Music made with <a href="https://srsergior.itch.io/bebop">Bebop</a></p>
<p><a href="/bbs/?pid=200041#p"> <span style="font-size: 16px;"><span style="color: #ffaabb;"> [ Continue Reading.. ] </span></span> </a></p></div><div style="display:table; margin-bottom:8px; margin-top: 8px"><a href="/bbs/?cat=7#tag=gamejam"><span class="tag">gamejam</span></a> <a href="/bbs/?cat=7#tag=picostevemo"><span class="tag">picostevemo</span></a> <a href="/bbs/?cat=7#tag=soulslike"><span class="tag">soulslike</span></a> </div>
			<div class=form_button style="float:left; margin-right:12px; margin-bottom:-10px" 
				onclick="toggle_set_button('rate_200041_like', 200041, 'like', 1);"
			>
				
	<div style="display:flex; align-items: center; cursor:pointer;"
		class="rate_200041_like"
		
	
			onclick="window.alert('Please log in first.')">
	<div 
		style="display:table; width:20px; height:20px"
		title="Give this post a star"
		class="i_rate_200041_like"
	>
			<img src="/gfx/set_like0.png" width=20 height=20>
		</div><div style="margin-left:4px; margin-right:6px; margin-top:2px; font-size:9pt; color:#999">4</div></div>
			</div>
		
			<div class=form_button style="float:left; margin-right:12px; margin-bottom:-10px" 
				onclick="toggle_set_button('rate_200041_fav', 200041, 'fav', 2);"
			>
				
	<div style="display:flex; align-items: center; cursor:pointer;"
		class="rate_200041_fav"
		
	
			onclick="window.alert('Please log in first.')">
	<div 
		style="display:table; width:20px; height:20px"
		title="Add to your favourites collection"
		class="i_rate_200041_fav"
	>
			<img src="/gfx/set_fav0.png" width=20 height=20>
		</div></div>
			</div>
		<a href="/bbs/?tid=160806#comments">
			<div class=form_button style="float:left; margin-right:12px; margin-bottom:-10px" >
				<img src="/gfx/i_discuss1.png" style="width:18px; height:16px; margin-right:8px; padding-top:2px; margin-bottom:-2px">
				1 comment
			</div>
		</a>
		<a href="/bbs/?uid=85395" title="kozm0naut" style="height:40px">
						<img loading="lazy"  src="/media/85395/picocolordance_24.gif" class=avatar_tiny style="float:left; width:32px; height:32px; margin-right:4px; margin-top:14px;"></a></div></div></div></div></div><br><div style="width:100%; height:1px; background-color:#555; margin-bottom:10px"></div><div style="display:block; width:100%; max-width:100%;
			padding-bottom:0px;  margin-bottom:0px; margin-bottom:-16px; padding-bottom:0px "><div id=p style="padding:8px; display:block;"><div id=p200039 style="display:flex; 
		min-width:240px; margin-bottom:16px; 
		"><div class="desktop_div"
			style=" margin-right:16px; padding-top:6px; min-width:72px; padding-right:8px; ">
			<center><a href=/bbs/?uid=156753><img class=avatar width=64 height=64 src="/bimg/pi/pi17.png">
			<br>
		</a><div style="min-width:54px; max-width:66px; display:table"></div> 
			</center>
			</div><div style="width:100%;"><div style="display:flex; width:100%; justify-content: space-between;"><div><div style="font-size:32px; color:#ccc;"><a href="/bbs/?tid=160805">Spirit Guardians 1.0</a></div><div style="display:table;color:#49f;font-size:10pt">
	<a href="/bbs/?uid=156753"><b style="color:#fff;font-size:12pt">Gonzzink</b></a>
	 &#8226; <a class="mobile_div" title="2026-11-28 23:55" href="/bbs/?pid=200039#p" style="color:#f8a">2026-11-28</a><a class="desktop_div" title="2026-11-28 23:55" href="/bbs/?pid=200039#p" style="color:#f8a">2026-11-28 23:55</a> &#8226; <div class=breadcrumbs style="display:inline; margin-left:0px; margin-top:4px"><div class=desktop_div><a href="/bbs">BBS</a>></div><a href="/bbs/?cat=7"> PICO-8</a>><a href="/bbs/?cat=7#sub=2"style="color:#fff">Cartridges</a></div></div></div><div style="max-width:64px; margin-left:4px"><div style="display:table; min-width:48px; min-height:48px">
		<div style=" margin:2px; background-color:#444;"><center>
				<div style="padding:8px; padding-left:8px; padding-right:8px;
					background-color:#444; display:table; cursor:pointer;
					"
				onClick="
					el1 = document.getElementById('set_extra_200039');
					if (toggle_visible(el1))
						install_dismisser(el1);
				">
					<img src="/gfx/top_drop.png" style="min-width:12px">
				</div> </center>  
		</div>
	
		</div>
	</div></div>
		<div id="set_extra_200039" style="display:none; float:right; width:288px; position:relative; top:34px; left:34px;
		"  >
		<div style=" padding:8px; background-color:#444;
			position:absolute; width:288px; 
			z-index: 300;
			box-shadow: -14px 14px 16px rgba(0.2, 0.0, 0.4, 0.1);
			"><div style="  margin:2px;">
			<div style="padding:4px; display:flex; background-color:#444;">
	<div style="display:flex; align-items: center; cursor:pointer;"
		class="rate_200039_watch"
		
	
			onclick="window.alert('Please log in first.')">
	<div 
		style="display:table; width:20px; height:20px"
		title=""
		class="i_rate_200039_watch"
	>
			<img src="/gfx/set_watch0.png" width=20 height=20>
		</div></div>
				<div style="margin-left:10px; cursor:pointer"
	onclick="toggle_set_button('rate_200039_watch', 200039, 'watch', 12);">Subscribe to this Thread<br><span style="color:#999;font-size:9pt">
			(Receive email notifications)</span></div>	</div>
		  </div><div style="  margin:2px;">
			<div style="padding:4px; display:flex; background-color:#444;">
	<div style="display:flex; align-items: center; cursor:pointer;"
		class="rate_200039_pinned"
		
	
			onclick="window.alert('Please log in first.')">
	<div 
		style="display:table; width:20px; height:20px"
		title=""
		class="i_rate_200039_pinned"
	>
			<img src="/gfx/set_pinned0.png" width=20 height=20>
		</div></div>
				<div style="margin-left:10px; cursor:pointer"
	onclick="toggle_set_button('rate_200039_pinned', 200039, 'pinned', 10);">Pin To Profile</div>	</div>
		  </div></div></div><br><div style="max-width:880px"><div style="min-height:44px;"><p>This is my first ever Pico-8 prototype that I hope to expand over time.</p>
<p>You are a Nawalli, a sorcerer, with a spirit animal that will automatically attack enemies for you. Your goal is to defeat all the enemies without letting them deplete your health. </p>
<p>When enemies touch you or your spirit, they drain your health, be careful! </p>
<p>I look forward to adding multiple rooms, different enemies, different spirits, and the goal is to have up to 3 spirits at once. Wish me luck and hope you enjoy.</p>
<p><div style="display:table; margin:0px; padding:0px"><div id="pspiritguardian-1" class="playarea_0" 
			style="width:100%;
			">
		<div id="cart_player_spiritguardian-1" style="overflow:hidden; display:; width:740px; 
			max-width:95vw; height:640px; max-height:95vw; background-color:#111">

			<div class="dormant_player" id="cart_player_dormant_spiritguardian-1" style="">

				<div style="position:absolute; z-index:20; padding:8px; max-width:740px;">
					<div style="font-size:15pt">
						<a  href="https://www.lexaloffle.com/bbs/?pid=spiritguardian#p">Spirit Guardians 1.0</a>
					</div>				
					<div style="font-size:11pt; margin-top:4px">
						by <a  href="https://www.lexaloffle.com/bbs/?uid=156753">Gonzzink</a>
					</div>					
				</div>
				
	
				<center><div id="dormant_label_container" style="display:; position:relative; background-color:#000;
									width:640; height:640; max-width:95vw; max-height:95vw; align-items:center;">


					<div style="display:flex; position:absolute; z-index:10; width:100%; height:100%; align-items:center;">
						
						<img style="cursor:pointer; width:80px; height:80px; margin:auto;"
						onClick="activate_p8_player('/play/pico8_0207.js', 'spiritguardian-1', '/bbs/cposts/sp/spiritguardian-1.p8.png', 'cart_player_spiritguardian-1', 'cart_player_dormant_spiritguardian-1');"
						src="/gfx/play80.png"/>
						
					</div>


					<img src="/bbs/thumbs/pico8_spiritguardian-1.png" style="opacity:0.7; width:100%; height:100%; ">

		
				</div></center>
			
			</div> <!-- dormant -->

		</div>
	<div style="display:table; width:100%; background-color:#222; padding-top:2px; padding-bottom:2px">
								<div class=desktop_div style="margin-top:4px;margin-left:8px;float:left;">
								<a href="/bbs/cposts/sp/spiritguardian-1.p8.png"><img src="/gfx/cart32.png" width=16 height=20></a>
								</div>
								
								<div style="margin-top:6px;margin-left:4px;float:left;">
								<font color=#999 size=1>
								
								<a title="Open Cartridge File" href="/bbs/cposts/sp/spiritguardian-1.p8.png">Cart</a> #spiritguardian-1

								| <span title="2026-11-28 23:49:39" >2026-11-28</span>

			 | 
	<a style="cursor:pointer;" 
	onclick='
 		
 		var el = document.getElementById("cartsrc_spiritguardian-1");
 		
 		if (el.style.display == "none")
		{
 			el.style.display = "";
			//print_cart_code("https://www.lexaloffle.com/bbs/cposts/sp/spiritguardian-1.p8.png", "cartsrc_spiritguardian-1");
		}
 		else
 			el.style.display = "none";
 		
		/*
 		microAjax("/bbs/snippet.php?cart_id=spiritguardian-1&src=1",
				function (retdata){
					var el = document.getElementById("cartsrc_spiritguardian-1");
					el.innerHTML = retdata;
					
				}
			);
		*/
 	'>
 	Code &#9661;</a>
	<span  class=desktop_div >
	|
	<a style="cursor:pointer;" 
	onclick='
 		
 		var el = document.getElementById("cartembed_spiritguardian-1");
 		
 		if (el.style.display == "none")
 			el.style.display = "";
 		else
 			el.style.display = "none";
 	'>
 	Embed &#9661;</a>
 	</span> | <span style="color:#777">No License</a> </div>
								
								<div class="desktop_div" style="float:right; margin-right:10px; margin-top:2px">
	<div style="display:flex; align-items: center; cursor:pointer;"
		class="rate_200039_fav"
		
	
			onclick="window.alert('Please log in first.')">
	<div 
		style="display:table; width:20px; height:20px"
		title="Add to your favourites collection"
		class="i_rate_200039_fav"
	>
			<img src="/gfx/set_fav0.png" width=20 height=20>
		</div></div></div>
								<div class="desktop_div" style="float:right; margin-right:10px; margin-top:2px">
	<div style="display:flex; align-items: center; cursor:pointer;"
		class="rate_200039_like"
		
	
			onclick="window.alert('Please log in first.')">
	<div 
		style="display:table; width:20px; height:20px"
		title="Give this post a star"
		class="i_rate_200039_like"
	>
			<img src="/gfx/set_like0.png" width=20 height=20>
		</div><div style="margin-left:4px; margin-right:6px; margin-top:2px; font-size:9pt; color:#999">1</div></div></div>
								
								</font></div></div></div>
 	<div style="max-width:740px; border:0px; margin:0px; padding:0px; background-color:#224; display:none" id="cartsrc_spiritguardian-1" >
	
		<iframe  loading="lazy" src="/bbs/snippet.php?cart_id=spiritguardian-1&src=1" style="width:100%; height:400px; border:none; overflow:hidden"></iframe>


	</div>
 	
	 	<div style="width:620px; display:none; background-color:#222;" id="cartembed_spiritguardian-1">
	
			<div style="padding:8px; display:table; color:#fff; width:100%">
				Copy and paste the snippet below into your HTML.
			</div> 
		
				<div style="padding:8px; display:table; color:#fab;">
					Note: This cartridge's settings do not allow embedded playback. A [Play at lexaloffle] link will be included instead.
				</div>
			
		
		<div style="padding:10px;">
		 	<textarea rows=5 class=lexinput  style="width:580px;height:50px;background-color:#fed;font-size:10pt;"><iframe src="https://www.lexaloffle.com/bbs/widget.php?pid=spiritguardian" allowfullscreen width="621" height="513" style="border:none; overflow:hidden"></iframe></textarea>
		</div>
		</div>
 	<br></p></div><div style="display:table; margin-bottom:8px; margin-top: 8px"><a href="/bbs/?cat=7#tag=action"><span class="tag">action</span></a> <a href="/bbs/?cat=7#tag=adventure"><span class="tag">adventure</span></a> <a href="/bbs/?cat=7#tag=top-down"><span class="tag">top-down</span></a> <a href="/bbs/?cat=7#tag=prototype"><span class="tag">prototype</span></a> <a href="/bbs/?cat=7#tag=creature"><span class="tag">creature</span></a> </div>
			<div class=form_button style="float:left; margin-right:12px; margin-bottom:-10px" 
				onclick="toggle_set_button('rate_200039_like', 200039, 'like', 1);"
			>
				
	<div style="display:flex; align-items: center; cursor:pointer;"
		class="rate_200039_like"
		
	
			onclick="window.alert('Please log in first.')">
	<div 
		style="display:table; width:20px; height:20px"
		title="Give this post a star"
		class="i_rate_200039_like"
	>
			<img src="/gfx/set_like0.png" width=20 height=20>
		</div><div style="margin-left:4px; margin-right:6px; margin-top:2px; font-size:9pt; color:#999">1</div></div>
			</div>
		
			<div class=form_button style="float:left; margin-right:12px; margin-bottom:-10px" 
				onclick="toggle_set_button('rate_200039_fav', 200039, 'fav', 2);"
			>
				
	<div style="display:flex; align-items: center; cursor:pointer;"
		class="rate_200039_fav"
		
	
			onclick="window.alert('Please log in first.')">
	<div 
		style="display:table; width:20px; height:20px"
		title="Add to your favourites collection"
		class="i_rate_200039_fav"
	>
			<img src="/gfx/set_fav0.png" width=20 height=20>
		</div></div>
			</div>
		<a href="/bbs/?tid=160805#comments">
			<div class=form_button style="float:left; margin-right:12px; margin-bottom:-10px" >
				<img src="/gfx/i_discuss1.png" style="width:18px; height:16px; margin-right:8px; padding-top:2px; margin-bottom:-2px">
				0 comments
			</div>
		</a>
		</div></div></div></div></div><br><div style="width:100%; height:1px; background-color:#555; margin-bottom:10px"></div><div style="display:block; width:100%; max-width:100%;
			padding-bottom:0px;  margin-bottom:0px; margin-bottom:-16px; padding-bottom:0px "><div id=p style="padding:8px; display:block;"><div id=p200025 style="display:flex; 
		min-width:240px; margin-bottom:16px; 
		"><div class="desktop_div"
			style=" margin-right:16px; padding-top:6px; min-width:72px; padding-right:8px; ">
			<center><a href=/bbs/?uid=67961><img class=avatar width=64 height=64 src="/media/67961/7_PicoPFP.png">
			<br>
		</a><div style="min-width:54px; max-width:66px; display:table"><a target=_twitter href="https://twitter.com/collectordev09" class=social_button>
	<img src="/gfx/so_twitter.png" width=16 height=16 
		style="float:left; margin-left:4px; margin-top:0px; margin-bottom:4px">
	</a><a target=_youtube href="https://youtube.com/@collectordev09" class=social_button>
	<img src="/gfx/so_youtube.png" width=16 height=16 
		style="float:left; margin-left:4px; margin-top:0px; margin-bottom:4px">
	</a><a target=_itch href="https://collectordev09itchio.itch.io/" class=social_button>
	<img src="/gfx/so_itch.png" width=16 height=16 
		style="float:left; margin-left:4px; margin-top:0px; margin-bottom:4px">
	</a><a target=_bluesky href="https://bsky.app/profile/collectordev09.bsky.social" class=social_button>
	<img src="/gfx/so_bluesky.png" width=16 height=16 
		style="float:left; margin-left:4px; margin-top:0px; margin-bottom:4px">
	</a></div> 
			</center>
			</div><div style="width:100%;"><div style="display:flex; width:100%; justify-content: space-between;"><div><div style="font-size:32px; color:#ccc;"><a href="/bbs/?tid=160796">Viper and the Dungeons Devlog 2</a></div><div style="display:table;color:#49f;font-size:10pt">
	<a href="/bbs/?uid=67961"><b style="color:#fff;font-size:12pt">CollectorDev09</b></a>
	 &#8226; <a class="mobile_div" title="2026-11-28 16:52" href="/bbs/?pid=200025#p" style="color:#f8a">2026-11-28</a><a class="desktop_div" title="2026-11-28 16:52" href="/bbs/?pid=200025#p" style="color:#f8a">2026-11-28 16:52</a> &#8226; <div class=breadcrumbs style="display:inline; margin-left:0px; margin-top:4px"><div class=desktop_div><a href="/bbs">BBS</a>></div><a href="/bbs/?cat=7"> PICO-8</a>><a href="/bbs/?cat=7#sub=3"style="color:#fff">Work in Progress</a></div></div></div><div style="max-width:64px; margin-left:4px"><div style="display:table; min-width:48px; min-height:48px">
		<div style=" margin:2px; background-color:#444;"><center>
				<div style="padding:8px; padding-left:8px; padding-right:8px;
					background-color:#444; display:table; cursor:pointer;
					"
				onClick="
					el1 = document.getElementById('set_extra_200025');
					if (toggle_visible(el1))
						install_dismisser(el1);
				">
					<img src="/gfx/top_drop.png" style="min-width:12px">
				</div> </center>  
		</div>
	
		</div>
	</div></div>
		<div id="set_extra_200025" style="display:none; float:right; width:288px; position:relative; top:34px; left:34px;
		"  >
		<div style=" padding:8px; background-color:#444;
			position:absolute; width:288px; 
			z-index: 300;
			box-shadow: -14px 14px 16px rgba(0.2, 0.0, 0.4, 0.1);
			"><div style="  margin:2px;">
			<div style="padding:4px; display:flex; background-color:#444;">
	<div style="display:flex; align-items: center; cursor:pointer;"
		class="rate_200025_watch"
		
	
			onclick="window.alert('Please log in first.')">
	<div 
		style="display:table; width:20px; height:20px"
		title=""
		class="i_rate_200025_watch"
	>
			<img src="/gfx/set_watch0.png" width=20 height=20>
		</div></div>
				<div style="margin-left:10px; cursor:pointer"
	onclick="toggle_set_button('rate_200025_watch', 200025, 'watch', 12);">Subscribe to this Thread<br><span style="color:#999;font-size:9pt">
			(Receive email notifications)</span></div>	</div>
		  </div><div style="  margin:2px;">
			<div style="padding:4px; display:flex; background-color:#444;">
	<div style="display:flex; align-items: center; cursor:pointer;"
		class="rate_200025_pinned"
		
	
			onclick="window.alert('Please log in first.')">
	<div 
		style="display:table; width:20px; height:20px"
		title=""
		class="i_rate_200025_pinned"
	>
			<img src="/gfx/set_pinned0.png" width=20 height=20>
		</div></div>
				<div style="margin-left:10px; cursor:pointer"
	onclick="toggle_set_button('rate_200025_pinned', 200025, 'pinned', 10);">Pin To Profile</div>	</div>
		  </div></div></div><br><div style="max-width:880px"><div style="min-height:44px;"><h1>Enemies and Bullets!</h1>
<p>I added enemies and bullets into the game! The enemy sprite art is probably gonna get redrawn because it's kinda supposed to be a placeholder at the moment. Here's a clip of the gameplay!</p>
<img loading="lazy" style="margin-bottom:16px" border=0 src="/media/67961/viper p8_8.gif" alt="" />
<h1>Collision Issues</h1>
<p>Pretty much all the collisions in the game are tile-based, rather than the actual position, this can lead to some inaccurate collision detection, so I still want to rework that soon, and maybe then I'll release a demo!</p></div><div style="display:table; margin-bottom:8px; margin-top: 8px"><a href="/bbs/?cat=7#tag=wip"><span class="tag">wip</span></a> <a href="/bbs/?cat=7#tag=2d"><span class="tag">2d</span></a> <a href="/bbs/?cat=7#tag=platformer"><span class="tag">platformer</span></a> <a href="/bbs/?cat=7#tag=devlog"><span class="tag">devlog</span></a> <a href="/bbs/?cat=7#tag=action"><span class="tag">action</span></a> </div>
			<div class=form_button style="float:left; margin-right:12px; margin-bottom:-10px" 
				onclick="toggle_set_button('rate_200025_like', 200025, 'like', 1);"
			>
				
	<div style="display:flex; align-items: center; cursor:pointer;"
		class="rate_200025_like"
		
	
			onclick="window.alert('Please log in first.')">
	<div 
		style="display:table; width:20px; height:20px"
		title="Give this post a star"
		class="i_rate_200025_like"
	>
			<img src="/gfx/set_like0.png" width=20 height=20>
		</div></div>
			</div>
		
			<div class=form_button style="float:left; margin-right:12px; margin-bottom:-10px" 
				onclick="toggle_set_button('rate_200025_fav', 200025, 'fav', 2);"
			>
				
	<div style="display:flex; align-items: center; cursor:pointer;"
		class="rate_200025_fav"
		
	
			onclick="window.alert('Please log in first.')">
	<div 
		style="display:table; width:20px; height:20px"
		title="Add to your favourites collection"
		class="i_rate_200025_fav"
	>
			<img src="/gfx/set_fav0.png" width=20 height=20>
		</div></div>
			</div>
		<a href="/bbs/?tid=160796#comments">
			<div class=form_button style="float:left; margin-right:12px; margin-bottom:-10px" >
				<img src="/gfx/i_discuss1.png" style="width:18px; height:16px; margin-right:8px; padding-top:2px; margin-bottom:-2px">
				0 comments
			</div>
		</a>
		</div></div></div></div></div><br><div style="width:100%; height:1px; background-color:#555; margin-bottom:10px"></div><div style="display:block; width:100%; max-width:100%;
			padding-bottom:0px;  margin-bottom:0px; margin-bottom:-16px; padding-bottom:0px "><div id=p style="padding:8px; display:block;"><div id=p190433 style="display:flex; 
		min-width:240px; margin-bottom:16px; 
		"><div class="desktop_div"
			style=" margin-right:16px; padding-top:6px; min-width:72px; padding-right:8px; ">
			<center><a href=/bbs/?uid=75327><img class=avatar width=64 height=64 src="/bimg/pi/pi31.png">
			<br>
		</a><div style="min-width:54px; max-width:66px; display:table"></div> 
			</center>
			</div><div style="width:100%;"><div style="display:flex; width:100%; justify-content: space-between;"><div><div style="font-size:32px; color:#ccc;"><a href="/bbs/?tid=157112">Summoners Gabit</a></div><div style="display:table;color:#49f;font-size:10pt">
	<a href="/bbs/?uid=75327"><b style="color:#fff;font-size:12pt">Shiowary</b></a>
	 &#8226; <a class="mobile_div" title="2026-11-28 16:46" href="/bbs/?pid=190433#p" style="color:#f8a">2026-11-28</a><a class="desktop_div" title="2026-11-28 16:46" href="/bbs/?pid=190433#p" style="color:#f8a">2026-11-28 16:46</a> &#8226; <div class=breadcrumbs style="display:inline; margin-left:0px; margin-top:4px"><div class=desktop_div><a href="/bbs">BBS</a>></div><a href="/bbs/?cat=7"> PICO-8</a>><a href="/bbs/?cat=7#sub=2"style="color:#fff">Cartridges</a></div></div></div><div style="max-width:64px; margin-left:4px"><div style="display:table; min-width:48px; min-height:48px">
		<div style=" margin:2px; background-color:#444;"><center>
				<div style="padding:8px; padding-left:8px; padding-right:8px;
					background-color:#444; display:table; cursor:pointer;
					"
				onClick="
					el1 = document.getElementById('set_extra_190433');
					if (toggle_visible(el1))
						install_dismisser(el1);
				">
					<img src="/gfx/top_drop.png" style="min-width:12px">
				</div> </center>  
		</div>
	
		</div>
	</div></div>
		<div id="set_extra_190433" style="display:none; float:right; width:288px; position:relative; top:34px; left:34px;
		"  >
		<div style=" padding:8px; background-color:#444;
			position:absolute; width:288px; 
			z-index: 300;
			box-shadow: -14px 14px 16px rgba(0.2, 0.0, 0.4, 0.1);
			"><div style="  margin:2px;">
			<div style="padding:4px; display:flex; background-color:#444;">
	<div style="display:flex; align-items: center; cursor:pointer;"
		class="rate_190433_watch"
		
	
			onclick="window.alert('Please log in first.')">
	<div 
		style="display:table; width:20px; height:20px"
		title=""
		class="i_rate_190433_watch"
	>
			<img src="/gfx/set_watch0.png" width=20 height=20>
		</div></div>
				<div style="margin-left:10px; cursor:pointer"
	onclick="toggle_set_button('rate_190433_watch', 190433, 'watch', 12);">Subscribe to this Thread<br><span style="color:#999;font-size:9pt">
			(Receive email notifications)</span></div>	</div>
		  </div><div style="  margin:2px;">
			<div style="padding:4px; display:flex; background-color:#444;">
	<div style="display:flex; align-items: center; cursor:pointer;"
		class="rate_190433_pinned"
		
	
			onclick="window.alert('Please log in first.')">
	<div 
		style="display:table; width:20px; height:20px"
		title=""
		class="i_rate_190433_pinned"
	>
			<img src="/gfx/set_pinned0.png" width=20 height=20>
		</div></div>
				<div style="margin-left:10px; cursor:pointer"
	onclick="toggle_set_button('rate_190433_pinned', 190433, 'pinned', 10);">Pin To Profile</div>	</div>
		  </div></div></div><br><div style="max-width:880px"><div style="min-height:44px;"><p><div style="display:table; margin:0px; padding:0px"><div id="psummonersgambit-1" class="playarea_0" 
			style="width:100%;
			">
		<div id="cart_player_summonersgambit-1" style="overflow:hidden; display:; width:740px; 
			max-width:95vw; height:640px; max-height:95vw; background-color:#111">

			<div class="dormant_player" id="cart_player_dormant_summonersgambit-1" style="">

				<div style="position:absolute; z-index:20; padding:8px; max-width:740px;">
					<div style="font-size:15pt">
						<a  href="https://www.lexaloffle.com/bbs/?pid=summonersgambit#p">summonersgambit</a>
					</div>				
					<div style="font-size:11pt; margin-top:4px">
						by <a  href="https://www.lexaloffle.com/bbs/?uid=75327">Shiowary</a>
					</div>					
				</div>
				
	
				<center><div id="dormant_label_container" style="display:; position:relative; background-color:#000;
									width:640; height:640; max-width:95vw; max-height:95vw; align-items:center;">


					<div style="display:flex; position:absolute; z-index:10; width:100%; height:100%; align-items:center;">
						
						<img style="cursor:pointer; width:80px; height:80px; margin:auto;"
						onClick="activate_p8_player('/play/pico8_0207.js', 'summonersgambit-1', '/bbs/cposts/su/summonersgambit-1.p8.png', 'cart_player_summonersgambit-1', 'cart_player_dormant_summonersgambit-1');"
						src="/gfx/play80.png"/>
						
					</div>


					<img src="/bbs/thumbs/pico8_summonersgambit-1.png" style="opacity:0.7; width:100%; height:100%; ">

		
				</div></center>
			
			</div> <!-- dormant -->

		</div>
	<div style="display:table; width:100%; background-color:#222; padding-top:2px; padding-bottom:2px">
								<div class=desktop_div style="margin-top:4px;margin-left:8px;float:left;">
								<a href="/bbs/cposts/su/summonersgambit-1.p8.png"><img src="/gfx/cart32.png" width=16 height=20></a>
								</div>
								
								<div style="margin-top:6px;margin-left:4px;float:left;">
								<font color=#999 size=1>
								
								<a title="Open Cartridge File" href="/bbs/cposts/su/summonersgambit-1.p8.png">Cart</a> #summonersgambit-1

								| <span title="2026-05-27 12:53:34" >2026-05-27</span>

			 | 
	<a style="cursor:pointer;" 
	onclick='
 		
 		var el = document.getElementById("cartsrc_summonersgambit-1");
 		
 		if (el.style.display == "none")
		{
 			el.style.display = "";
			//print_cart_code("https://www.lexaloffle.com/bbs/cposts/su/summonersgambit-1.p8.png", "cartsrc_summonersgambit-1");
		}
 		else
 			el.style.display = "none";
 		
		/*
 		microAjax("/bbs/snippet.php?cart_id=summonersgambit-1&src=1",
				function (retdata){
					var el = document.getElementById("cartsrc_summonersgambit-1");
					el.innerHTML = retdata;
					
				}
			);
		*/
 	'>
 	Code &#9661;</a>
	<span  class=desktop_div >
	|
	<a style="cursor:pointer;" 
	onclick='
 		
 		var el = document.getElementById("cartembed_summonersgambit-1");
 		
 		if (el.style.display == "none")
 			el.style.display = "";
 		else
 			el.style.display = "none";
 	'>
 	Embed &#9661;</a>
 	</span> | <span class="desktop_div" style="color:#666">License:</span> <a target=_cc4 href="https://creativecommons.org/licenses/by-nc-sa/4.0/" style="color:#aaa">CC4-BY-NC-SA</a></div>
								
								<div class="desktop_div" style="float:right; margin-right:10px; margin-top:2px">
	<div style="display:flex; align-items: center; cursor:pointer;"
		class="rate_190434_fav"
		
	
			onclick="window.alert('Please log in first.')">
	<div 
		style="display:table; width:20px; height:20px"
		title="Add to your favourites collection"
		class="i_rate_190434_fav"
	>
			<img src="/gfx/set_fav0.png" width=20 height=20>
		</div></div></div>
								<div class="desktop_div" style="float:right; margin-right:10px; margin-top:2px">
	<div style="display:flex; align-items: center; cursor:pointer;"
		class="rate_190434_like"
		
	
			onclick="window.alert('Please log in first.')">
	<div 
		style="display:table; width:20px; height:20px"
		title="Give this post a star"
		class="i_rate_190434_like"
	>
			<img src="/gfx/set_like0.png" width=20 height=20>
		</div><div style="margin-left:4px; margin-right:6px; margin-top:2px; font-size:9pt; color:#999">1</div></div></div>
								
								</font></div></div></div>
 	<div style="max-width:740px; border:0px; margin:0px; padding:0px; background-color:#224; display:none" id="cartsrc_summonersgambit-1" >
	
		<iframe  loading="lazy" src="/bbs/snippet.php?cart_id=summonersgambit-1&src=1" style="width:100%; height:400px; border:none; overflow:hidden"></iframe>


	</div>
 	
	 	<div style="width:620px; display:none; background-color:#222;" id="cartembed_summonersgambit-1">
	
			<div style="padding:8px; display:table; color:#fff; width:100%">
				Copy and paste the snippet below into your HTML.
			</div> 
		
		
		<div style="padding:10px;">
		 	<textarea rows=5 class=lexinput  style="width:580px;height:50px;background-color:#fed;font-size:10pt;"><iframe src="https://www.lexaloffle.com/bbs/widget.php?pid=summonersgambit" allowfullscreen width="621" height="513" style="border:none; overflow:hidden"></iframe></textarea>
		</div>
		</div>
 	<br></p>
<h1>Introduction</h1>
<p>Are you willing to put your soul on the line to archive <em>divine enlightenment</em>.<br />
You don&acute;t know what forces can see the rift opened by your hand and what you might let into our world by your actions<br />
only by staying in control of your impulses you shall be granted entrance into the <strong>Paleroma</strong>.<br />
The entity who first answers your call is <em>Lucy</em>, <strong>DO NOT BE MEAN TO HER</strong>.</p>
<h1>How to play</h1>
<p>In summoners gambit your goal is to beat lucy in a game of Succlu, a game similar to the human game <strong>Blackjack</strong>.<br />
The goal changes each round and the one closer wins, going over however will instantly loose the round.<br />
Each round the summoner is given one item to use whenever, powerful tools to bend the demonic game to ones favor.</p>
<h1>Credits</h1>
<p>-the dialogue box is based on the code of :<a href="https://www.lexaloffle.com/bbs/?tid=28465">https://www.lexaloffle.com/bbs/?tid=28465</a>, with some modifications on my end<br />
-Gnostic History :<a href="https://www.youtube.com/watch?v=d0lvPrt3OFM">https://www.youtube.com/watch?v=d0lvPrt3OFM</a><br />
-and of course my lovely playtesters &lt;3</p></div>
			<div class=form_button style="float:left; margin-right:12px; margin-bottom:-10px" 
				onclick="toggle_set_button('rate_190433_like', 190433, 'like', 1);"
			>
				
	<div style="display:flex; align-items: center; cursor:pointer;"
		class="rate_190433_like"
		
	
			onclick="window.alert('Please log in first.')">
	<div 
		style="display:table; width:20px; height:20px"
		title="Give this post a star"
		class="i_rate_190433_like"
	>
			<img src="/gfx/set_like0.png" width=20 height=20>
		</div></div>
			</div>
		
			<div class=form_button style="float:left; margin-right:12px; margin-bottom:-10px" 
				onclick="toggle_set_button('rate_190433_fav', 190433, 'fav', 2);"
			>
				
	<div style="display:flex; align-items: center; cursor:pointer;"
		class="rate_190433_fav"
		
	
			onclick="window.alert('Please log in first.')">
	<div 
		style="display:table; width:20px; height:20px"
		title="Add to your favourites collection"
		class="i_rate_190433_fav"
	>
			<img src="/gfx/set_fav0.png" width=20 height=20>
		</div></div>
			</div>
		<a href="/bbs/?tid=157112#comments">
			<div class=form_button style="float:left; margin-right:12px; margin-bottom:-10px" >
				<img src="/gfx/i_discuss1.png" style="width:18px; height:16px; margin-right:8px; padding-top:2px; margin-bottom:-2px">
				0 comments
			</div>
		</a>
		</div></div></div></div></div><br><div style="width:100%; height:1px; background-color:#555; margin-bottom:10px"></div><div style="display:block; width:100%; max-width:100%;
			padding-bottom:0px;  margin-bottom:0px; margin-bottom:-16px; padding-bottom:0px "><div id=p style="padding:8px; display:block;"><div id=p200003 style="display:flex; 
		min-width:240px; margin-bottom:16px; 
		"><div class="desktop_div"
			style=" margin-right:16px; padding-top:6px; min-width:72px; padding-right:8px; ">
			<center><a href=/bbs/?uid=152958><img class=avatar width=64 height=64 src="/bimg/pi/pi30.png">
			<br>
		</a><div style="min-width:54px; max-width:66px; display:table"></div> 
			</center>
			</div><div style="width:100%;"><div style="display:flex; width:100%; justify-content: space-between;"><div><div style="font-size:32px; color:#ccc;"><a href="/bbs/?tid=160784">Tables Within Tables Issues</a></div><div style="display:table;color:#49f;font-size:10pt">
	<a href="/bbs/?uid=152958"><b style="color:#fff;font-size:12pt">prolo</b></a>
	 &#8226; <a class="mobile_div" title="2026-11-28 02:37   *edited 2026-11-28 05:37" href="/bbs/?pid=200003#p" style="color:#f8a">2026-11-28*</a><a class="desktop_div" title="2026-11-28 02:37   *edited 2026-11-28 05:37" href="/bbs/?pid=200003#p" style="color:#f8a">2026-11-28 02:37*</a> &#8226; <div class=breadcrumbs style="display:inline; margin-left:0px; margin-top:4px"><div class=desktop_div><a href="/bbs">BBS</a>></div><a href="/bbs/?cat=7"> PICO-8</a>><a href="/bbs/?cat=7#sub=3"style="color:#fff">Work in Progress</a></div></div></div><div style="max-width:64px; margin-left:4px"><div style="display:table; min-width:48px; min-height:48px">
		<div style=" margin:2px; background-color:#444;"><center>
				<div style="padding:8px; padding-left:8px; padding-right:8px;
					background-color:#444; display:table; cursor:pointer;
					"
				onClick="
					el1 = document.getElementById('set_extra_200003');
					if (toggle_visible(el1))
						install_dismisser(el1);
				">
					<img src="/gfx/top_drop.png" style="min-width:12px">
				</div> </center>  
		</div>
	
		</div>
	</div></div>
		<div id="set_extra_200003" style="display:none; float:right; width:288px; position:relative; top:34px; left:34px;
		"  >
		<div style=" padding:8px; background-color:#444;
			position:absolute; width:288px; 
			z-index: 300;
			box-shadow: -14px 14px 16px rgba(0.2, 0.0, 0.4, 0.1);
			"><div style="  margin:2px;">
			<div style="padding:4px; display:flex; background-color:#444;">
	<div style="display:flex; align-items: center; cursor:pointer;"
		class="rate_200003_watch"
		
	
			onclick="window.alert('Please log in first.')">
	<div 
		style="display:table; width:20px; height:20px"
		title=""
		class="i_rate_200003_watch"
	>
			<img src="/gfx/set_watch0.png" width=20 height=20>
		</div></div>
				<div style="margin-left:10px; cursor:pointer"
	onclick="toggle_set_button('rate_200003_watch', 200003, 'watch', 12);">Subscribe to this Thread<br><span style="color:#999;font-size:9pt">
			(Receive email notifications)</span></div>	</div>
		  </div><div style="  margin:2px;">
			<div style="padding:4px; display:flex; background-color:#444;">
	<div style="display:flex; align-items: center; cursor:pointer;"
		class="rate_200003_pinned"
		
	
			onclick="window.alert('Please log in first.')">
	<div 
		style="display:table; width:20px; height:20px"
		title=""
		class="i_rate_200003_pinned"
	>
			<img src="/gfx/set_pinned0.png" width=20 height=20>
		</div></div>
				<div style="margin-left:10px; cursor:pointer"
	onclick="toggle_set_button('rate_200003_pinned', 200003, 'pinned', 10);">Pin To Profile</div>	</div>
		  </div></div></div><br><div style="max-width:880px"><div style="min-height:44px;"><p><div style="display:table; margin:0px; padding:0px"><div id="pyuzopapima-0" class="playarea_0" 
			style="width:100%;
			">
		<div id="cart_player_yuzopapima-0" style="overflow:hidden; display:; width:740px; 
			max-width:95vw; height:640px; max-height:95vw; background-color:#111">

			<div class="dormant_player" id="cart_player_dormant_yuzopapima-0" style="">

				<div style="position:absolute; z-index:20; padding:8px; max-width:740px;">
					<div style="font-size:15pt">
						<a  href="https://www.lexaloffle.com/bbs/?pid=yuzopapima#p">yuzopapima</a>
					</div>				
					<div style="font-size:11pt; margin-top:4px">
						by <a  href="https://www.lexaloffle.com/bbs/?uid=152958">prolo</a>
					</div>					
				</div>
				
	
				<center><div id="dormant_label_container" style="display:; position:relative; background-color:#000;
									width:640; height:640; max-width:95vw; max-height:95vw; align-items:center;">


					<div style="display:flex; position:absolute; z-index:10; width:100%; height:100%; align-items:center;">
						
						<img style="cursor:pointer; width:80px; height:80px; margin:auto;"
						onClick="activate_p8_player('/play/pico8_0207.js', 'yuzopapima-0', '/bbs/cposts/yu/yuzopapima-0.p8.png', 'cart_player_yuzopapima-0', 'cart_player_dormant_yuzopapima-0');"
						src="/gfx/play80.png"/>
						
					</div>


					<img src="/bbs/thumbs/pico8_yuzopapima-0.png" style="opacity:0.7; width:100%; height:100%; ">

		
				</div></center>
			
			</div> <!-- dormant -->

		</div>
	<div style="display:table; width:100%; background-color:#222; padding-top:2px; padding-bottom:2px">
								<div class=desktop_div style="margin-top:4px;margin-left:8px;float:left;">
								<a href="/bbs/cposts/yu/yuzopapima-0.p8.png"><img src="/gfx/cart32.png" width=16 height=20></a>
								</div>
								
								<div style="margin-top:6px;margin-left:4px;float:left;">
								<font color=#999 size=1>
								
								<a title="Open Cartridge File" href="/bbs/cposts/yu/yuzopapima-0.p8.png">Cart</a> #yuzopapima-0

								| <span title="2026-11-28 02:21:21" >2026-11-28</span>

			 | 
	<a style="cursor:pointer;" 
	onclick='
 		
 		var el = document.getElementById("cartsrc_yuzopapima-0");
 		
 		if (el.style.display == "none")
		{
 			el.style.display = "";
			//print_cart_code("https://www.lexaloffle.com/bbs/cposts/yu/yuzopapima-0.p8.png", "cartsrc_yuzopapima-0");
		}
 		else
 			el.style.display = "none";
 		
		/*
 		microAjax("/bbs/snippet.php?cart_id=yuzopapima-0&src=1",
				function (retdata){
					var el = document.getElementById("cartsrc_yuzopapima-0");
					el.innerHTML = retdata;
					
				}
			);
		*/
 	'>
 	Code &#9661;</a>
	<span  class=desktop_div >
	|
	<a style="cursor:pointer;" 
	onclick='
 		
 		var el = document.getElementById("cartembed_yuzopapima-0");
 		
 		if (el.style.display == "none")
 			el.style.display = "";
 		else
 			el.style.display = "none";
 	'>
 	Embed &#9661;</a>
 	</span> | <span style="color:#777">No License</a> </div>
								
								<div class="desktop_div" style="float:right; margin-right:10px; margin-top:2px">
	<div style="display:flex; align-items: center; cursor:pointer;"
		class="rate_200003_fav"
		
	
			onclick="window.alert('Please log in first.')">
	<div 
		style="display:table; width:20px; height:20px"
		title="Add to your favourites collection"
		class="i_rate_200003_fav"
	>
			<img src="/gfx/set_fav0.png" width=20 height=20>
		</div></div></div>
								<div class="desktop_div" style="float:right; margin-right:10px; margin-top:2px">
	<div style="display:flex; align-items: center; cursor:pointer;"
		class="rate_200003_like"
		
	
			onclick="window.alert('Please log in first.')">
	<div 
		style="display:table; width:20px; height:20px"
		title="Give this post a star"
		class="i_rate_200003_like"
	>
			<img src="/gfx/set_like0.png" width=20 height=20>
		</div></div></div>
								
								</font></div></div></div>
 	<div style="max-width:740px; border:0px; margin:0px; padding:0px; background-color:#224; display:none" id="cartsrc_yuzopapima-0" >
	
		<iframe  loading="lazy" src="/bbs/snippet.php?cart_id=yuzopapima-0&src=1" style="width:100%; height:400px; border:none; overflow:hidden"></iframe>


	</div>
 	
	 	<div style="width:620px; display:none; background-color:#222;" id="cartembed_yuzopapima-0">
	
			<div style="padding:8px; display:table; color:#fff; width:100%">
				Copy and paste the snippet below into your HTML.
			</div> 
		
				<div style="padding:8px; display:table; color:#fab;">
					Note: This cartridge's settings do not allow embedded playback. A [Play at lexaloffle] link will be included instead.
				</div>
			
		
		<div style="padding:10px;">
		 	<textarea rows=5 class=lexinput  style="width:580px;height:50px;background-color:#fed;font-size:10pt;"><iframe src="https://www.lexaloffle.com/bbs/widget.php?pid=yuzopapima" allowfullscreen width="621" height="513" style="border:none; overflow:hidden"></iframe></textarea>
		</div>
		</div>
 	<br></p>
<p>Hello!</p>
<p>I have been working on creating my first Pico-8 game and I am having an issue with tables. Ive been trying to migrate my objects from defining them individually to creating them with tables. I've made progress and can create multiple objects, but I don't know how to get values from a table within a table. I'm trying to have collision between a sword and an enemy, which are both tables that are in different tables. I can use for loops to get the values of the parent table, but I don't know how to get values from the child tables because they do not have names. If I wanted to get an x or a y value from these tables, how would I? I have my game linked if you want to take a look but it is kind of messy.</p>
<p><a href="/bbs/?pid=200003#p"> <span style="font-size: 16px;"><span style="color: #ffaabb;"> [ Continue Reading.. ] </span></span> </a></p></div><div style="display:table; margin-bottom:8px; margin-top: 8px"><a href="/bbs/?cat=7#tag=help"><span class="tag">help</span></a> </div>
			<div class=form_button style="float:left; margin-right:12px; margin-bottom:-10px" 
				onclick="toggle_set_button('rate_200003_like', 200003, 'like', 1);"
			>
				
	<div style="display:flex; align-items: center; cursor:pointer;"
		class="rate_200003_like"
		
	
			onclick="window.alert('Please log in first.')">
	<div 
		style="display:table; width:20px; height:20px"
		title="Give this post a star"
		class="i_rate_200003_like"
	>
			<img src="/gfx/set_like0.png" width=20 height=20>
		</div></div>
			</div>
		
			<div class=form_button style="float:left; margin-right:12px; margin-bottom:-10px" 
				onclick="toggle_set_button('rate_200003_fav', 200003, 'fav', 2);"
			>
				
	<div style="display:flex; align-items: center; cursor:pointer;"
		class="rate_200003_fav"
		
	
			onclick="window.alert('Please log in first.')">
	<div 
		style="display:table; width:20px; height:20px"
		title="Add to your favourites collection"
		class="i_rate_200003_fav"
	>
			<img src="/gfx/set_fav0.png" width=20 height=20>
		</div></div>
			</div>
		<a href="/bbs/?tid=160784#comments">
			<div class=form_button style="float:left; margin-right:12px; margin-bottom:-10px" >
				<img src="/gfx/i_discuss1.png" style="width:18px; height:16px; margin-right:8px; padding-top:2px; margin-bottom:-2px">
				2 comments
			</div>
		</a>
		<a href="/bbs/?uid=82211" title="RealShadowCaster" style="height:40px">
						<img loading="lazy"  src="/media/82211/7_realshadowcaster.png" class=avatar_tiny style="float:left; width:32px; height:32px; margin-right:4px; margin-top:14px;"></a><a href="/bbs/?uid=152958" title="prolo" style="height:40px">
						<img loading="lazy"  src="/bimg/pi/pi30.png" class=avatar_tiny style="float:left; width:32px; height:32px; margin-right:4px; margin-top:14px;"></a></div></div></div></div></div><br><div style="width:100%; height:1px; background-color:#555; margin-bottom:10px"></div><div style="display:block; width:100%; max-width:100%;
			padding-bottom:0px;  margin-bottom:0px; margin-bottom:-16px; padding-bottom:0px "><div id=p style="padding:8px; display:block;"><div id=p199998 style="display:flex; 
		min-width:240px; margin-bottom:16px; 
		"><div class="desktop_div"
			style=" margin-right:16px; padding-top:6px; min-width:72px; padding-right:8px; ">
			<center><a href=/bbs/?uid=69516><img class=avatar width=64 height=64 src="/bimg/pi/pi12.png">
			<br>
		</a><div style="min-width:54px; max-width:66px; display:table"></div> 
			</center>
			</div><div style="width:100%;"><div style="display:flex; width:100%; justify-content: space-between;"><div><div style="font-size:32px; color:#ccc;"><a href="/bbs/?tid=160781">snowbrawl</a></div><div style="display:table;color:#49f;font-size:10pt">
	<a href="/bbs/?uid=69516"><b style="color:#fff;font-size:12pt">EZ_ICE</b></a>
	 &#8226; <a class="mobile_div" title="2026-11-27 21:14   *edited 2026-11-27 22:50" href="/bbs/?pid=199998#p" style="color:#f8a">2026-11-27*</a><a class="desktop_div" title="2026-11-27 21:14   *edited 2026-11-27 22:50" href="/bbs/?pid=199998#p" style="color:#f8a">2026-11-27 21:14*</a> &#8226; <div class=breadcrumbs style="display:inline; margin-left:0px; margin-top:4px"><div class=desktop_div><a href="/bbs">BBS</a>></div><a href="/bbs/?cat=7"> PICO-8</a>><a href="/bbs/?cat=7#sub=2"style="color:#fff">Cartridges</a></div></div></div><div style="max-width:64px; margin-left:4px"><div style="display:table; min-width:48px; min-height:48px">
		<div style=" margin:2px; background-color:#444;"><center>
				<div style="padding:8px; padding-left:8px; padding-right:8px;
					background-color:#444; display:table; cursor:pointer;
					"
				onClick="
					el1 = document.getElementById('set_extra_199998');
					if (toggle_visible(el1))
						install_dismisser(el1);
				">
					<img src="/gfx/top_drop.png" style="min-width:12px">
				</div> </center>  
		</div>
	
		</div>
	</div></div>
		<div id="set_extra_199998" style="display:none; float:right; width:288px; position:relative; top:34px; left:34px;
		"  >
		<div style=" padding:8px; background-color:#444;
			position:absolute; width:288px; 
			z-index: 300;
			box-shadow: -14px 14px 16px rgba(0.2, 0.0, 0.4, 0.1);
			"><div style="  margin:2px;">
			<div style="padding:4px; display:flex; background-color:#444;">
	<div style="display:flex; align-items: center; cursor:pointer;"
		class="rate_199998_watch"
		
	
			onclick="window.alert('Please log in first.')">
	<div 
		style="display:table; width:20px; height:20px"
		title=""
		class="i_rate_199998_watch"
	>
			<img src="/gfx/set_watch0.png" width=20 height=20>
		</div></div>
				<div style="margin-left:10px; cursor:pointer"
	onclick="toggle_set_button('rate_199998_watch', 199998, 'watch', 12);">Subscribe to this Thread<br><span style="color:#999;font-size:9pt">
			(Receive email notifications)</span></div>	</div>
		  </div><div style="  margin:2px;">
			<div style="padding:4px; display:flex; background-color:#444;">
	<div style="display:flex; align-items: center; cursor:pointer;"
		class="rate_199998_pinned"
		
	
			onclick="window.alert('Please log in first.')">
	<div 
		style="display:table; width:20px; height:20px"
		title=""
		class="i_rate_199998_pinned"
	>
			<img src="/gfx/set_pinned0.png" width=20 height=20>
		</div></div>
				<div style="margin-left:10px; cursor:pointer"
	onclick="toggle_set_button('rate_199998_pinned', 199998, 'pinned', 10);">Pin To Profile</div>	</div>
		  </div></div></div><br><div style="max-width:880px"><div style="min-height:44px;"><p><div style="display:table; margin:0px; padding:0px"><div id="psnowbrawl2-0" class="playarea_0" 
			style="width:100%;
			">
		<div id="cart_player_snowbrawl2-0" style="overflow:hidden; display:; width:740px; 
			max-width:95vw; height:640px; max-height:95vw; background-color:#111">

			<div class="dormant_player" id="cart_player_dormant_snowbrawl2-0" style="">

				<div style="position:absolute; z-index:20; padding:8px; max-width:740px;">
					<div style="font-size:15pt">
						<a  href="https://www.lexaloffle.com/bbs/?pid=snowbrawl2#p">snowbrawl</a>
					</div>				
					<div style="font-size:11pt; margin-top:4px">
						by <a  href="https://www.lexaloffle.com/bbs/?uid=69516">EZ_ICE</a>
					</div>					
				</div>
				
	
				<center><div id="dormant_label_container" style="display:; position:relative; background-color:#000;
									width:640; height:640; max-width:95vw; max-height:95vw; align-items:center;">


					<div style="display:flex; position:absolute; z-index:10; width:100%; height:100%; align-items:center;">
						
						<img style="cursor:pointer; width:80px; height:80px; margin:auto;"
						onClick="activate_p8_player('/play/pico8_0207.js', 'snowbrawl2-0', '/bbs/cposts/sn/snowbrawl2-0.p8.png', 'cart_player_snowbrawl2-0', 'cart_player_dormant_snowbrawl2-0');"
						src="/gfx/play80.png"/>
						
					</div>


					<img src="/bbs/thumbs/pico8_snowbrawl2-0.png" style="opacity:0.7; width:100%; height:100%; ">

		
				</div></center>
			
			</div> <!-- dormant -->

		</div>
	<div style="display:table; width:100%; background-color:#222; padding-top:2px; padding-bottom:2px">
								<div class=desktop_div style="margin-top:4px;margin-left:8px;float:left;">
								<a href="/bbs/cposts/sn/snowbrawl2-0.p8.png"><img src="/gfx/cart32.png" width=16 height=20></a>
								</div>
								
								<div style="margin-top:6px;margin-left:4px;float:left;">
								<font color=#999 size=1>
								
								<a title="Open Cartridge File" href="/bbs/cposts/sn/snowbrawl2-0.p8.png">Cart</a> #snowbrawl2-0

								| <span title="2026-11-27 21:09:53" >2026-11-27</span>

			 | 
	<a style="cursor:pointer;" 
	onclick='
 		
 		var el = document.getElementById("cartsrc_snowbrawl2-0");
 		
 		if (el.style.display == "none")
		{
 			el.style.display = "";
			//print_cart_code("https://www.lexaloffle.com/bbs/cposts/sn/snowbrawl2-0.p8.png", "cartsrc_snowbrawl2-0");
		}
 		else
 			el.style.display = "none";
 		
		/*
 		microAjax("/bbs/snippet.php?cart_id=snowbrawl2-0&src=1",
				function (retdata){
					var el = document.getElementById("cartsrc_snowbrawl2-0");
					el.innerHTML = retdata;
					
				}
			);
		*/
 	'>
 	Code &#9661;</a>
	<span  class=desktop_div >
	|
	<a style="cursor:pointer;" 
	onclick='
 		
 		var el = document.getElementById("cartembed_snowbrawl2-0");
 		
 		if (el.style.display == "none")
 			el.style.display = "";
 		else
 			el.style.display = "none";
 	'>
 	Embed &#9661;</a>
 	</span> | <span style="color:#777">No License</a> </div>
								
								<div class="desktop_div" style="float:right; margin-right:10px; margin-top:2px">
	<div style="display:flex; align-items: center; cursor:pointer;"
		class="rate_199998_fav"
		
	
			onclick="window.alert('Please log in first.')">
	<div 
		style="display:table; width:20px; height:20px"
		title="Add to your favourites collection"
		class="i_rate_199998_fav"
	>
			<img src="/gfx/set_fav0.png" width=20 height=20>
		</div></div></div>
								<div class="desktop_div" style="float:right; margin-right:10px; margin-top:2px">
	<div style="display:flex; align-items: center; cursor:pointer;"
		class="rate_199998_like"
		
	
			onclick="window.alert('Please log in first.')">
	<div 
		style="display:table; width:20px; height:20px"
		title="Give this post a star"
		class="i_rate_199998_like"
	>
			<img src="/gfx/set_like0.png" width=20 height=20>
		</div><div style="margin-left:4px; margin-right:6px; margin-top:2px; font-size:9pt; color:#999">4</div></div></div>
								
								</font></div></div></div>
 	<div style="max-width:740px; border:0px; margin:0px; padding:0px; background-color:#224; display:none" id="cartsrc_snowbrawl2-0" >
	
		<iframe  loading="lazy" src="/bbs/snippet.php?cart_id=snowbrawl2-0&src=1" style="width:100%; height:400px; border:none; overflow:hidden"></iframe>


	</div>
 	
	 	<div style="width:620px; display:none; background-color:#222;" id="cartembed_snowbrawl2-0">
	
			<div style="padding:8px; display:table; color:#fff; width:100%">
				Copy and paste the snippet below into your HTML.
			</div> 
		
				<div style="padding:8px; display:table; color:#fab;">
					Note: This cartridge's settings do not allow embedded playback. A [Play at lexaloffle] link will be included instead.
				</div>
			
		
		<div style="padding:10px;">
		 	<textarea rows=5 class=lexinput  style="width:580px;height:50px;background-color:#fed;font-size:10pt;"><iframe src="https://www.lexaloffle.com/bbs/widget.php?pid=snowbrawl2" allowfullscreen width="621" height="513" style="border:none; overflow:hidden"></iframe></textarea>
		</div>
		</div>
 	<br></p>
<h1>SNOWBRAWL &mdash; a snowball battle royale</h1>
<p>SNOWBRAWL is a snowball battle royale for 13 brawlers &mdash; you and 12 brawlers, free-for-all. Three hits and you're a snowman for good. Last one standing wins. The brawlers fight each other too.</p>
<p>Packages keep landing on doorsteps around the map. Steal them. Inside might be a: </p>
<p>BIG BALL (one hit, straight to snowman)<br />
EZ ICE BALL (flies flat and fast, longer reach)<br />
DOUBLE PACK (carry 10 snowballs instead of 5)<br />
HEART that fills a spent heart back up</p>
<p>But one package in six is a trap &mdash; it bursts in stinky green smoke, slows you down, you drop all of your snowballs and everyone knows it's you and comes pelting.</p>
<h1>Controls</h1>
<p><a href="/bbs/?pid=199998#p"> <span style="font-size: 16px;"><span style="color: #ffaabb;"> [ Continue Reading.. ] </span></span> </a></p></div><div style="display:table; margin-bottom:8px; margin-top: 8px"><a href="/bbs/?cat=7#tag=battleroyale"><span class="tag">battleroyale</span></a> </div>
			<div class=form_button style="float:left; margin-right:12px; margin-bottom:-10px" 
				onclick="toggle_set_button('rate_199998_like', 199998, 'like', 1);"
			>
				
	<div style="display:flex; align-items: center; cursor:pointer;"
		class="rate_199998_like"
		
	
			onclick="window.alert('Please log in first.')">
	<div 
		style="display:table; width:20px; height:20px"
		title="Give this post a star"
		class="i_rate_199998_like"
	>
			<img src="/gfx/set_like0.png" width=20 height=20>
		</div><div style="margin-left:4px; margin-right:6px; margin-top:2px; font-size:9pt; color:#999">4</div></div>
			</div>
		
			<div class=form_button style="float:left; margin-right:12px; margin-bottom:-10px" 
				onclick="toggle_set_button('rate_199998_fav', 199998, 'fav', 2);"
			>
				
	<div style="display:flex; align-items: center; cursor:pointer;"
		class="rate_199998_fav"
		
	
			onclick="window.alert('Please log in first.')">
	<div 
		style="display:table; width:20px; height:20px"
		title="Add to your favourites collection"
		class="i_rate_199998_fav"
	>
			<img src="/gfx/set_fav0.png" width=20 height=20>
		</div></div>
			</div>
		<a href="/bbs/?tid=160781#comments">
			<div class=form_button style="float:left; margin-right:12px; margin-bottom:-10px" >
				<img src="/gfx/i_discuss1.png" style="width:18px; height:16px; margin-right:8px; padding-top:2px; margin-bottom:-2px">
				0 comments
			</div>
		</a>
		</div></div></div></div></div><br><div style="width:100%; height:1px; background-color:#555; margin-bottom:10px"></div><div style="display:block; width:100%; max-width:100%;
			padding-bottom:0px;  margin-bottom:0px; margin-bottom:-16px; padding-bottom:0px "><div id=p style="padding:8px; display:block;"><div id=p199979 style="display:flex; 
		min-width:240px; margin-bottom:16px; 
		"><div class="desktop_div"
			style=" margin-right:16px; padding-top:6px; min-width:72px; padding-right:8px; ">
			<center><a href=/bbs/?uid=156650><img class=avatar width=64 height=64 src="/bimg/pi/pi10.png">
			<br>
		</a><div style="min-width:54px; max-width:66px; display:table"></div> 
			</center>
			</div><div style="width:100%;"><div style="display:flex; width:100%; justify-content: space-between;"><div><div style="font-size:32px; color:#ccc;"><a href="/bbs/?tid=160773">Final Girl</a></div><div style="display:table;color:#49f;font-size:10pt">
	<a href="/bbs/?uid=156650"><b style="color:#fff;font-size:12pt">absentbird</b></a>
	 &#8226; <a class="mobile_div" title="2026-11-27 06:50   *edited 2026-11-27 19:18" href="/bbs/?pid=199979#p" style="color:#f8a">2026-11-27*</a><a class="desktop_div" title="2026-11-27 06:50   *edited 2026-11-27 19:18" href="/bbs/?pid=199979#p" style="color:#f8a">2026-11-27 06:50*</a> &#8226; <div class=breadcrumbs style="display:inline; margin-left:0px; margin-top:4px"><div class=desktop_div><a href="/bbs">BBS</a>></div><a href="/bbs/?cat=7"> PICO-8</a>><a href="/bbs/?cat=7#sub=2"style="color:#fff">Cartridges</a></div></div></div><div style="max-width:64px; margin-left:4px"><div style="display:table; min-width:48px; min-height:48px">
		<div style=" margin:2px; background-color:#444;"><center>
				<div style="padding:8px; padding-left:8px; padding-right:8px;
					background-color:#444; display:table; cursor:pointer;
					"
				onClick="
					el1 = document.getElementById('set_extra_199979');
					if (toggle_visible(el1))
						install_dismisser(el1);
				">
					<img src="/gfx/top_drop.png" style="min-width:12px">
				</div> </center>  
		</div>
	
		</div>
	</div></div>
		<div id="set_extra_199979" style="display:none; float:right; width:288px; position:relative; top:34px; left:34px;
		"  >
		<div style=" padding:8px; background-color:#444;
			position:absolute; width:288px; 
			z-index: 300;
			box-shadow: -14px 14px 16px rgba(0.2, 0.0, 0.4, 0.1);
			"><div style="  margin:2px;">
			<div style="padding:4px; display:flex; background-color:#444;">
	<div style="display:flex; align-items: center; cursor:pointer;"
		class="rate_199979_watch"
		
	
			onclick="window.alert('Please log in first.')">
	<div 
		style="display:table; width:20px; height:20px"
		title=""
		class="i_rate_199979_watch"
	>
			<img src="/gfx/set_watch0.png" width=20 height=20>
		</div></div>
				<div style="margin-left:10px; cursor:pointer"
	onclick="toggle_set_button('rate_199979_watch', 199979, 'watch', 12);">Subscribe to this Thread<br><span style="color:#999;font-size:9pt">
			(Receive email notifications)</span></div>	</div>
		  </div><div style="  margin:2px;">
			<div style="padding:4px; display:flex; background-color:#444;">
	<div style="display:flex; align-items: center; cursor:pointer;"
		class="rate_199979_pinned"
		
	
			onclick="window.alert('Please log in first.')">
	<div 
		style="display:table; width:20px; height:20px"
		title=""
		class="i_rate_199979_pinned"
	>
			<img src="/gfx/set_pinned0.png" width=20 height=20>
		</div></div>
				<div style="margin-left:10px; cursor:pointer"
	onclick="toggle_set_button('rate_199979_pinned', 199979, 'pinned', 10);">Pin To Profile</div>	</div>
		  </div></div></div><br><div style="max-width:880px"><div style="min-height:44px;"><p><div style="display:table; margin:0px; padding:0px"><div id="pfinalgirl-3" class="playarea_0" 
			style="width:100%;
			">
		<div id="cart_player_finalgirl-3" style="overflow:hidden; display:; width:740px; 
			max-width:95vw; height:640px; max-height:95vw; background-color:#111">

			<div class="dormant_player" id="cart_player_dormant_finalgirl-3" style="">

				<div style="position:absolute; z-index:20; padding:8px; max-width:740px;">
					<div style="font-size:15pt">
						<a  href="https://www.lexaloffle.com/bbs/?pid=finalgirl#p">finalgirl</a>
					</div>				
					<div style="font-size:11pt; margin-top:4px">
						by <a  href="https://www.lexaloffle.com/bbs/?uid=156650">absentbird</a>
					</div>					
				</div>
				
	
				<center><div id="dormant_label_container" style="display:; position:relative; background-color:#000;
									width:640; height:640; max-width:95vw; max-height:95vw; align-items:center;">


					<div style="display:flex; position:absolute; z-index:10; width:100%; height:100%; align-items:center;">
						
						<img style="cursor:pointer; width:80px; height:80px; margin:auto;"
						onClick="activate_p8_player('/play/pico8_0207.js', 'finalgirl-3', '/bbs/cposts/fi/finalgirl-3.p8.png', 'cart_player_finalgirl-3', 'cart_player_dormant_finalgirl-3');"
						src="/gfx/play80.png"/>
						
					</div>


					<img src="/bbs/thumbs/pico8_finalgirl-3.png" style="opacity:0.7; width:100%; height:100%; ">

		
				</div></center>
			
			</div> <!-- dormant -->

		</div>
	<div style="display:table; width:100%; background-color:#222; padding-top:2px; padding-bottom:2px">
								<div class=desktop_div style="margin-top:4px;margin-left:8px;float:left;">
								<a href="/bbs/cposts/fi/finalgirl-3.p8.png"><img src="/gfx/cart32.png" width=16 height=20></a>
								</div>
								
								<div style="margin-top:6px;margin-left:4px;float:left;">
								<font color=#999 size=1>
								
								<a title="Open Cartridge File" href="/bbs/cposts/fi/finalgirl-3.p8.png">Cart</a> #finalgirl-3

								| <span title="2026-11-27 19:17:38" >2026-11-27</span>

			 | 
	<a style="cursor:pointer;" 
	onclick='
 		
 		var el = document.getElementById("cartsrc_finalgirl-3");
 		
 		if (el.style.display == "none")
		{
 			el.style.display = "";
			//print_cart_code("https://www.lexaloffle.com/bbs/cposts/fi/finalgirl-3.p8.png", "cartsrc_finalgirl-3");
		}
 		else
 			el.style.display = "none";
 		
		/*
 		microAjax("/bbs/snippet.php?cart_id=finalgirl-3&src=1",
				function (retdata){
					var el = document.getElementById("cartsrc_finalgirl-3");
					el.innerHTML = retdata;
					
				}
			);
		*/
 	'>
 	Code &#9661;</a>
	<span  class=desktop_div >
	|
	<a style="cursor:pointer;" 
	onclick='
 		
 		var el = document.getElementById("cartembed_finalgirl-3");
 		
 		if (el.style.display == "none")
 			el.style.display = "";
 		else
 			el.style.display = "none";
 	'>
 	Embed &#9661;</a>
 	</span> | <span class="desktop_div" style="color:#666">License:</span> <a target=_cc4 href="https://creativecommons.org/licenses/by-nc-sa/4.0/" style="color:#aaa">CC4-BY-NC-SA</a></div>
								
								<div class="desktop_div" style="float:right; margin-right:10px; margin-top:2px">
	<div style="display:flex; align-items: center; cursor:pointer;"
		class="rate_199979_fav"
		
	
			onclick="window.alert('Please log in first.')">
	<div 
		style="display:table; width:20px; height:20px"
		title="Add to your favourites collection"
		class="i_rate_199979_fav"
	>
			<img src="/gfx/set_fav0.png" width=20 height=20>
		</div></div></div>
								<div class="desktop_div" style="float:right; margin-right:10px; margin-top:2px">
	<div style="display:flex; align-items: center; cursor:pointer;"
		class="rate_199979_like"
		
	
			onclick="window.alert('Please log in first.')">
	<div 
		style="display:table; width:20px; height:20px"
		title="Give this post a star"
		class="i_rate_199979_like"
	>
			<img src="/gfx/set_like0.png" width=20 height=20>
		</div><div style="margin-left:4px; margin-right:6px; margin-top:2px; font-size:9pt; color:#999">8</div></div></div>
								
								</font></div></div></div>
 	<div style="max-width:740px; border:0px; margin:0px; padding:0px; background-color:#224; display:none" id="cartsrc_finalgirl-3" >
	
		<iframe  loading="lazy" src="/bbs/snippet.php?cart_id=finalgirl-3&src=1" style="width:100%; height:400px; border:none; overflow:hidden"></iframe>


	</div>
 	
	 	<div style="width:620px; display:none; background-color:#222;" id="cartembed_finalgirl-3">
	
			<div style="padding:8px; display:table; color:#fff; width:100%">
				Copy and paste the snippet below into your HTML.
			</div> 
		
		
		<div style="padding:10px;">
		 	<textarea rows=5 class=lexinput  style="width:580px;height:50px;background-color:#fed;font-size:10pt;"><iframe src="https://www.lexaloffle.com/bbs/widget.php?pid=finalgirl" allowfullscreen width="621" height="513" style="border:none; overflow:hidden"></iframe></textarea>
		</div>
		</div>
 	<br><br />
Trapped in a maze, pursued by evil creatures.<br />
A weapon appears in each level, use it to break free.</p>
<p>The stake defeats the vampire.<br />
The bullet defeats the werewolf.<br />
The cross defeats the skeleton.<br />
The torch defeats the monster.</p>
<p>They can only be killed when your hair is blue and they are scared.</p>
<p>Press X to start the game.</p>
<p>Forked from Pico-Man by UrbanMonk</p></div><div style="display:table; margin-bottom:8px; margin-top: 8px"><a href="/bbs/?cat=7#tag=arcade"><span class="tag">arcade</span></a> <a href="/bbs/?cat=7#tag=retro"><span class="tag">retro</span></a> <a href="/bbs/?cat=7#tag=pac-man"><span class="tag">pac-man</span></a> </div>
			<div class=form_button style="float:left; margin-right:12px; margin-bottom:-10px" 
				onclick="toggle_set_button('rate_199979_like', 199979, 'like', 1);"
			>
				
	<div style="display:flex; align-items: center; cursor:pointer;"
		class="rate_199979_like"
		
	
			onclick="window.alert('Please log in first.')">
	<div 
		style="display:table; width:20px; height:20px"
		title="Give this post a star"
		class="i_rate_199979_like"
	>
			<img src="/gfx/set_like0.png" width=20 height=20>
		</div><div style="margin-left:4px; margin-right:6px; margin-top:2px; font-size:9pt; color:#999">8</div></div>
			</div>
		
			<div class=form_button style="float:left; margin-right:12px; margin-bottom:-10px" 
				onclick="toggle_set_button('rate_199979_fav', 199979, 'fav', 2);"
			>
				
	<div style="display:flex; align-items: center; cursor:pointer;"
		class="rate_199979_fav"
		
	
			onclick="window.alert('Please log in first.')">
	<div 
		style="display:table; width:20px; height:20px"
		title="Add to your favourites collection"
		class="i_rate_199979_fav"
	>
			<img src="/gfx/set_fav0.png" width=20 height=20>
		</div></div>
			</div>
		<a href="/bbs/?tid=160773#comments">
			<div class=form_button style="float:left; margin-right:12px; margin-bottom:-10px" >
				<img src="/gfx/i_discuss1.png" style="width:18px; height:16px; margin-right:8px; padding-top:2px; margin-bottom:-2px">
				0 comments
			</div>
		</a>
		</div></div></div></div></div><br><div style="width:100%; height:1px; background-color:#555; margin-bottom:10px"></div><div style="display:block; width:100%; max-width:100%;
			padding-bottom:0px;  margin-bottom:0px; margin-bottom:-16px; padding-bottom:0px "><div id=p style="padding:8px; display:block;"><div id=p199973 style="display:flex; 
		min-width:240px; margin-bottom:16px; 
		"><div class="desktop_div"
			style=" margin-right:16px; padding-top:6px; min-width:72px; padding-right:8px; ">
			<center><a href=/bbs/?uid=67961><img class=avatar width=64 height=64 src="/media/67961/7_PicoPFP.png">
			<br>
		</a><div style="min-width:54px; max-width:66px; display:table"><a target=_twitter href="https://twitter.com/collectordev09" class=social_button>
	<img src="/gfx/so_twitter.png" width=16 height=16 
		style="float:left; margin-left:4px; margin-top:0px; margin-bottom:4px">
	</a><a target=_youtube href="https://youtube.com/@collectordev09" class=social_button>
	<img src="/gfx/so_youtube.png" width=16 height=16 
		style="float:left; margin-left:4px; margin-top:0px; margin-bottom:4px">
	</a><a target=_itch href="https://collectordev09itchio.itch.io/" class=social_button>
	<img src="/gfx/so_itch.png" width=16 height=16 
		style="float:left; margin-left:4px; margin-top:0px; margin-bottom:4px">
	</a><a target=_bluesky href="https://bsky.app/profile/collectordev09.bsky.social" class=social_button>
	<img src="/gfx/so_bluesky.png" width=16 height=16 
		style="float:left; margin-left:4px; margin-top:0px; margin-bottom:4px">
	</a></div> 
			</center>
			</div><div style="width:100%;"><div style="display:flex; width:100%; justify-content: space-between;"><div><div style="font-size:32px; color:#ccc;"><a href="/bbs/?tid=160770">Viper and the Dungeons Devlog 1 </a></div><div style="display:table;color:#49f;font-size:10pt">
	<a href="/bbs/?uid=67961"><b style="color:#fff;font-size:12pt">CollectorDev09</b></a>
	 &#8226; <a class="mobile_div" title="2026-11-27 04:39" href="/bbs/?pid=199973#p" style="color:#f8a">2026-11-27</a><a class="desktop_div" title="2026-11-27 04:39" href="/bbs/?pid=199973#p" style="color:#f8a">2026-11-27 04:39</a> &#8226; <div class=breadcrumbs style="display:inline; margin-left:0px; margin-top:4px"><div class=desktop_div><a href="/bbs">BBS</a>></div><a href="/bbs/?cat=7"> PICO-8</a>><a href="/bbs/?cat=7#sub=3"style="color:#fff">Work in Progress</a></div></div></div><div style="max-width:64px; margin-left:4px"><div style="display:table; min-width:48px; min-height:48px">
		<div style=" margin:2px; background-color:#444;"><center>
				<div style="padding:8px; padding-left:8px; padding-right:8px;
					background-color:#444; display:table; cursor:pointer;
					"
				onClick="
					el1 = document.getElementById('set_extra_199973');
					if (toggle_visible(el1))
						install_dismisser(el1);
				">
					<img src="/gfx/top_drop.png" style="min-width:12px">
				</div> </center>  
		</div>
	
		</div>
	</div></div>
		<div id="set_extra_199973" style="display:none; float:right; width:288px; position:relative; top:34px; left:34px;
		"  >
		<div style=" padding:8px; background-color:#444;
			position:absolute; width:288px; 
			z-index: 300;
			box-shadow: -14px 14px 16px rgba(0.2, 0.0, 0.4, 0.1);
			"><div style="  margin:2px;">
			<div style="padding:4px; display:flex; background-color:#444;">
	<div style="display:flex; align-items: center; cursor:pointer;"
		class="rate_199973_watch"
		
	
			onclick="window.alert('Please log in first.')">
	<div 
		style="display:table; width:20px; height:20px"
		title=""
		class="i_rate_199973_watch"
	>
			<img src="/gfx/set_watch0.png" width=20 height=20>
		</div></div>
				<div style="margin-left:10px; cursor:pointer"
	onclick="toggle_set_button('rate_199973_watch', 199973, 'watch', 12);">Subscribe to this Thread<br><span style="color:#999;font-size:9pt">
			(Receive email notifications)</span></div>	</div>
		  </div><div style="  margin:2px;">
			<div style="padding:4px; display:flex; background-color:#444;">
	<div style="display:flex; align-items: center; cursor:pointer;"
		class="rate_199973_pinned"
		
	
			onclick="window.alert('Please log in first.')">
	<div 
		style="display:table; width:20px; height:20px"
		title=""
		class="i_rate_199973_pinned"
	>
			<img src="/gfx/set_pinned0.png" width=20 height=20>
		</div></div>
				<div style="margin-left:10px; cursor:pointer"
	onclick="toggle_set_button('rate_199973_pinned', 199973, 'pinned', 10);">Pin To Profile</div>	</div>
		  </div></div></div><br><div style="max-width:880px"><div style="min-height:44px;"><p>I'm making a game called Viper and The Dungeons. It's a simple 2D platformer that I started working on a few days ago when I picked up Pico-8 for the first time in like, two years lol. This is very early in development but I'm hoping to release a small demo sometime soon. For now, I'll just post some of the progress I'm making!</p>
<p>This is some small gameplay (I added coins but there aren't enemies yet)</p>
<img loading="lazy" style="margin-bottom:16px" border=0 src="/media/67961/viper p8_4.gif" alt="" />
<p>There's a debug mode that is mainly for mapping out coins.</p>
<img loading="lazy" style="margin-bottom:16px" border=0 src="/media/67961/viper p8_6.gif" alt="" /></div><div style="display:table; margin-bottom:8px; margin-top: 8px"><a href="/bbs/?cat=7#tag=platformer"><span class="tag">platformer</span></a> <a href="/bbs/?cat=7#tag=2d"><span class="tag">2d</span></a> <a href="/bbs/?cat=7#tag=wip"><span class="tag">wip</span></a> </div>
			<div class=form_button style="float:left; margin-right:12px; margin-bottom:-10px" 
				onclick="toggle_set_button('rate_199973_like', 199973, 'like', 1);"
			>
				
	<div style="display:flex; align-items: center; cursor:pointer;"
		class="rate_199973_like"
		
	
			onclick="window.alert('Please log in first.')">
	<div 
		style="display:table; width:20px; height:20px"
		title="Give this post a star"
		class="i_rate_199973_like"
	>
			<img src="/gfx/set_like0.png" width=20 height=20>
		</div></div>
			</div>
		
			<div class=form_button style="float:left; margin-right:12px; margin-bottom:-10px" 
				onclick="toggle_set_button('rate_199973_fav', 199973, 'fav', 2);"
			>
				
	<div style="display:flex; align-items: center; cursor:pointer;"
		class="rate_199973_fav"
		
	
			onclick="window.alert('Please log in first.')">
	<div 
		style="display:table; width:20px; height:20px"
		title="Add to your favourites collection"
		class="i_rate_199973_fav"
	>
			<img src="/gfx/set_fav0.png" width=20 height=20>
		</div></div>
			</div>
		<a href="/bbs/?tid=160770#comments">
			<div class=form_button style="float:left; margin-right:12px; margin-bottom:-10px" >
				<img src="/gfx/i_discuss1.png" style="width:18px; height:16px; margin-right:8px; padding-top:2px; margin-bottom:-2px">
				2 comments
			</div>
		</a>
		<a href="/bbs/?uid=133473" title="Aetherpixel" style="height:40px">
						<img loading="lazy"  src="/media/133473/2_Vask_Sunset16x.png" class=avatar_tiny style="float:left; width:32px; height:32px; margin-right:4px; margin-top:14px;"></a><a href="/bbs/?uid=67961" title="CollectorDev09" style="height:40px">
						<img loading="lazy"  src="/media/67961/7_PicoPFP.png" class=avatar_tiny style="float:left; width:32px; height:32px; margin-right:4px; margin-top:14px;"></a></div></div></div></div></div><br><div style="width:100%; height:1px; background-color:#555; margin-bottom:10px"></div><div style="display:block; width:100%; max-width:100%;
			padding-bottom:0px;  margin-bottom:0px; margin-bottom:-16px; padding-bottom:0px "><div id=p style="padding:8px; display:block;"><div id=p199950 style="display:flex; 
		min-width:240px; margin-bottom:16px; 
		"><div class="desktop_div"
			style=" margin-right:16px; padding-top:6px; min-width:72px; padding-right:8px; ">
			<center><a href=/bbs/?uid=129747><img class=avatar width=64 height=64 src="/bimg/pi/pi19.png">
			<br>
		</a><div style="min-width:54px; max-width:66px; display:table"></div> 
			</center>
			</div><div style="width:100%;"><div style="display:flex; width:100%; justify-content: space-between;"><div><div style="font-size:32px; color:#ccc;"><a href="/bbs/?tid=160760">squirrel_fall</a></div><div style="display:table;color:#49f;font-size:10pt">
	<a href="/bbs/?uid=129747"><b style="color:#fff;font-size:12pt">TizianoBR</b></a>
	 &#8226; <a class="mobile_div" title="2026-11-26 17:26" href="/bbs/?pid=199950#p" style="color:#f8a">2026-11-26</a><a class="desktop_div" title="2026-11-26 17:26" href="/bbs/?pid=199950#p" style="color:#f8a">2026-11-26 17:26</a> &#8226; <div class=breadcrumbs style="display:inline; margin-left:0px; margin-top:4px"><div class=desktop_div><a href="/bbs">BBS</a>></div><a href="/bbs/?cat=7"> PICO-8</a>><a href="/bbs/?cat=7#sub=2"style="color:#fff">Cartridges</a></div></div></div><div style="max-width:64px; margin-left:4px"><div style="display:table; min-width:48px; min-height:48px">
		<div style=" margin:2px; background-color:#444;"><center>
				<div style="padding:8px; padding-left:8px; padding-right:8px;
					background-color:#444; display:table; cursor:pointer;
					"
				onClick="
					el1 = document.getElementById('set_extra_199950');
					if (toggle_visible(el1))
						install_dismisser(el1);
				">
					<img src="/gfx/top_drop.png" style="min-width:12px">
				</div> </center>  
		</div>
	
		</div>
	</div></div>
		<div id="set_extra_199950" style="display:none; float:right; width:288px; position:relative; top:34px; left:34px;
		"  >
		<div style=" padding:8px; background-color:#444;
			position:absolute; width:288px; 
			z-index: 300;
			box-shadow: -14px 14px 16px rgba(0.2, 0.0, 0.4, 0.1);
			"><div style="  margin:2px;">
			<div style="padding:4px; display:flex; background-color:#444;">
	<div style="display:flex; align-items: center; cursor:pointer;"
		class="rate_199950_watch"
		
	
			onclick="window.alert('Please log in first.')">
	<div 
		style="display:table; width:20px; height:20px"
		title=""
		class="i_rate_199950_watch"
	>
			<img src="/gfx/set_watch0.png" width=20 height=20>
		</div></div>
				<div style="margin-left:10px; cursor:pointer"
	onclick="toggle_set_button('rate_199950_watch', 199950, 'watch', 12);">Subscribe to this Thread<br><span style="color:#999;font-size:9pt">
			(Receive email notifications)</span></div>	</div>
		  </div><div style="  margin:2px;">
			<div style="padding:4px; display:flex; background-color:#444;">
	<div style="display:flex; align-items: center; cursor:pointer;"
		class="rate_199950_pinned"
		
	
			onclick="window.alert('Please log in first.')">
	<div 
		style="display:table; width:20px; height:20px"
		title=""
		class="i_rate_199950_pinned"
	>
			<img src="/gfx/set_pinned0.png" width=20 height=20>
		</div></div>
				<div style="margin-left:10px; cursor:pointer"
	onclick="toggle_set_button('rate_199950_pinned', 199950, 'pinned', 10);">Pin To Profile</div>	</div>
		  </div></div></div><br><div style="max-width:880px"><div style="min-height:44px;"><p><div style="display:table; margin:0px; padding:0px"><div id="psquirrel_fall-0" class="playarea_0" 
			style="width:100%;
			">
		<div id="cart_player_squirrel_fall-0" style="overflow:hidden; display:; width:740px; 
			max-width:95vw; height:640px; max-height:95vw; background-color:#111">

			<div class="dormant_player" id="cart_player_dormant_squirrel_fall-0" style="">

				<div style="position:absolute; z-index:20; padding:8px; max-width:740px;">
					<div style="font-size:15pt">
						<a  href="https://www.lexaloffle.com/bbs/?pid=squirrel_fall#p">squirrel_fall</a>
					</div>				
					<div style="font-size:11pt; margin-top:4px">
						by <a  href="https://www.lexaloffle.com/bbs/?uid=129747">TizianoBR</a>
					</div>					
				</div>
				
	
				<center><div id="dormant_label_container" style="display:; position:relative; background-color:#000;
									width:640; height:640; max-width:95vw; max-height:95vw; align-items:center;">


					<div style="display:flex; position:absolute; z-index:10; width:100%; height:100%; align-items:center;">
						
						<img style="cursor:pointer; width:80px; height:80px; margin:auto;"
						onClick="activate_p8_player('/play/pico8_0207.js', 'squirrel_fall-0', '/bbs/cposts/sq/squirrel_fall-0.p8.png', 'cart_player_squirrel_fall-0', 'cart_player_dormant_squirrel_fall-0');"
						src="/gfx/play80.png"/>
						
					</div>


					<img src="/bbs/thumbs/pico8_squirrel_fall-0.png" style="opacity:0.7; width:100%; height:100%; ">

		
				</div></center>
			
			</div> <!-- dormant -->

		</div>
	<div style="display:table; width:100%; background-color:#222; padding-top:2px; padding-bottom:2px">
								<div class=desktop_div style="margin-top:4px;margin-left:8px;float:left;">
								<a href="/bbs/cposts/sq/squirrel_fall-0.p8.png"><img src="/gfx/cart32.png" width=16 height=20></a>
								</div>
								
								<div style="margin-top:6px;margin-left:4px;float:left;">
								<font color=#999 size=1>
								
								<a title="Open Cartridge File" href="/bbs/cposts/sq/squirrel_fall-0.p8.png">Cart</a> #squirrel_fall-0

								| <span title="2026-11-26 17:03:28" >2026-11-26</span>

			 | 
	<a style="cursor:pointer;" 
	onclick='
 		
 		var el = document.getElementById("cartsrc_squirrel_fall-0");
 		
 		if (el.style.display == "none")
		{
 			el.style.display = "";
			//print_cart_code("https://www.lexaloffle.com/bbs/cposts/sq/squirrel_fall-0.p8.png", "cartsrc_squirrel_fall-0");
		}
 		else
 			el.style.display = "none";
 		
		/*
 		microAjax("/bbs/snippet.php?cart_id=squirrel_fall-0&src=1",
				function (retdata){
					var el = document.getElementById("cartsrc_squirrel_fall-0");
					el.innerHTML = retdata;
					
				}
			);
		*/
 	'>
 	Code &#9661;</a>
	<span  class=desktop_div >
	|
	<a style="cursor:pointer;" 
	onclick='
 		
 		var el = document.getElementById("cartembed_squirrel_fall-0");
 		
 		if (el.style.display == "none")
 			el.style.display = "";
 		else
 			el.style.display = "none";
 	'>
 	Embed &#9661;</a>
 	</span> | <span class="desktop_div" style="color:#666">License:</span> <a target=_cc4 href="https://creativecommons.org/licenses/by-nc-sa/4.0/" style="color:#aaa">CC4-BY-NC-SA</a></div>
								
								<div class="desktop_div" style="float:right; margin-right:10px; margin-top:2px">
	<div style="display:flex; align-items: center; cursor:pointer;"
		class="rate_199950_fav"
		
	
			onclick="window.alert('Please log in first.')">
	<div 
		style="display:table; width:20px; height:20px"
		title="Add to your favourites collection"
		class="i_rate_199950_fav"
	>
			<img src="/gfx/set_fav0.png" width=20 height=20>
		</div></div></div>
								<div class="desktop_div" style="float:right; margin-right:10px; margin-top:2px">
	<div style="display:flex; align-items: center; cursor:pointer;"
		class="rate_199950_like"
		
	
			onclick="window.alert('Please log in first.')">
	<div 
		style="display:table; width:20px; height:20px"
		title="Give this post a star"
		class="i_rate_199950_like"
	>
			<img src="/gfx/set_like0.png" width=20 height=20>
		</div><div style="margin-left:4px; margin-right:6px; margin-top:2px; font-size:9pt; color:#999">4</div></div></div>
								
								</font></div></div></div>
 	<div style="max-width:740px; border:0px; margin:0px; padding:0px; background-color:#224; display:none" id="cartsrc_squirrel_fall-0" >
	
		<iframe  loading="lazy" src="/bbs/snippet.php?cart_id=squirrel_fall-0&src=1" style="width:100%; height:400px; border:none; overflow:hidden"></iframe>


	</div>
 	
	 	<div style="width:620px; display:none; background-color:#222;" id="cartembed_squirrel_fall-0">
	
			<div style="padding:8px; display:table; color:#fff; width:100%">
				Copy and paste the snippet below into your HTML.
			</div> 
		
		
		<div style="padding:10px;">
		 	<textarea rows=5 class=lexinput  style="width:580px;height:50px;background-color:#fed;font-size:10pt;"><iframe src="https://www.lexaloffle.com/bbs/widget.php?pid=squirrel_fall" allowfullscreen width="621" height="513" style="border:none; overflow:hidden"></iframe></textarea>
		</div>
		</div>
 	<br></p>
<p>Here's my first game! I started following Dylan Bennett's 'lander' tutorial, though I changed it up a bit and ended up adding several extra features.</p>
<p>I hope you have fun with it!</p></div><div style="display:table; margin-bottom:8px; margin-top: 8px"><a href="/bbs/?cat=7#tag=arcade"><span class="tag">arcade</span></a> </div>
			<div class=form_button style="float:left; margin-right:12px; margin-bottom:-10px" 
				onclick="toggle_set_button('rate_199950_like', 199950, 'like', 1);"
			>
				
	<div style="display:flex; align-items: center; cursor:pointer;"
		class="rate_199950_like"
		
	
			onclick="window.alert('Please log in first.')">
	<div 
		style="display:table; width:20px; height:20px"
		title="Give this post a star"
		class="i_rate_199950_like"
	>
			<img src="/gfx/set_like0.png" width=20 height=20>
		</div><div style="margin-left:4px; margin-right:6px; margin-top:2px; font-size:9pt; color:#999">4</div></div>
			</div>
		
			<div class=form_button style="float:left; margin-right:12px; margin-bottom:-10px" 
				onclick="toggle_set_button('rate_199950_fav', 199950, 'fav', 2);"
			>
				
	<div style="display:flex; align-items: center; cursor:pointer;"
		class="rate_199950_fav"
		
	
			onclick="window.alert('Please log in first.')">
	<div 
		style="display:table; width:20px; height:20px"
		title="Add to your favourites collection"
		class="i_rate_199950_fav"
	>
			<img src="/gfx/set_fav0.png" width=20 height=20>
		</div></div>
			</div>
		<a href="/bbs/?tid=160760#comments">
			<div class=form_button style="float:left; margin-right:12px; margin-bottom:-10px" >
				<img src="/gfx/i_discuss1.png" style="width:18px; height:16px; margin-right:8px; padding-top:2px; margin-bottom:-2px">
				1 comment
			</div>
		</a>
		<a href="/bbs/?uid=120460" title="RobKohr" style="height:40px">
						<img loading="lazy"  src="/media/120460/headshot.png" class=avatar_tiny style="float:left; width:32px; height:32px; margin-right:4px; margin-top:14px;"></a></div></div></div></div></div><br><div style="width:100%; height:1px; background-color:#555; margin-bottom:10px"></div><div style="display:block; width:100%; max-width:100%;
			padding-bottom:0px;  margin-bottom:0px; margin-bottom:-16px; padding-bottom:0px "><div id=p style="padding:8px; display:block;"><div id=p199932 style="display:flex; 
		min-width:240px; margin-bottom:16px; 
		"><div class="desktop_div"
			style=" margin-right:16px; padding-top:6px; min-width:72px; padding-right:8px; ">
			<center><a href=/bbs/?uid=100536><img class=avatar width=64 height=64 src="/bimg/pi/pi24.png">
			<br>
		</a><div style="min-width:54px; max-width:66px; display:table"></div> 
			</center>
			</div><div style="width:100%;"><div style="display:flex; width:100%; justify-content: space-between;"><div><div style="font-size:32px; color:#ccc;"><a href="/bbs/?tid=160754">Run free my child</a></div><div style="display:table;color:#49f;font-size:10pt">
	<a href="/bbs/?uid=100536"><b style="color:#fff;font-size:12pt">AlrtCypress</b></a>
	 &#8226; <a class="mobile_div" title="2026-11-26 02:44   *edited 2026-11-26 17:53" href="/bbs/?pid=199932#p" style="color:#f8a">2026-11-26*</a><a class="desktop_div" title="2026-11-26 02:44   *edited 2026-11-26 17:53" href="/bbs/?pid=199932#p" style="color:#f8a">2026-11-26 02:44*</a> &#8226; <div class=breadcrumbs style="display:inline; margin-left:0px; margin-top:4px"><div class=desktop_div><a href="/bbs">BBS</a>></div><a href="/bbs/?cat=7"> PICO-8</a>><a href="/bbs/?cat=7#sub=3"style="color:#fff">Work in Progress</a></div></div></div><div style="max-width:64px; margin-left:4px"><div style="display:table; min-width:48px; min-height:48px">
		<div style=" margin:2px; background-color:#444;"><center>
				<div style="padding:8px; padding-left:8px; padding-right:8px;
					background-color:#444; display:table; cursor:pointer;
					"
				onClick="
					el1 = document.getElementById('set_extra_199932');
					if (toggle_visible(el1))
						install_dismisser(el1);
				">
					<img src="/gfx/top_drop.png" style="min-width:12px">
				</div> </center>  
		</div>
	
		</div>
	</div></div>
		<div id="set_extra_199932" style="display:none; float:right; width:288px; position:relative; top:34px; left:34px;
		"  >
		<div style=" padding:8px; background-color:#444;
			position:absolute; width:288px; 
			z-index: 300;
			box-shadow: -14px 14px 16px rgba(0.2, 0.0, 0.4, 0.1);
			"><div style="  margin:2px;">
			<div style="padding:4px; display:flex; background-color:#444;">
	<div style="display:flex; align-items: center; cursor:pointer;"
		class="rate_199932_watch"
		
	
			onclick="window.alert('Please log in first.')">
	<div 
		style="display:table; width:20px; height:20px"
		title=""
		class="i_rate_199932_watch"
	>
			<img src="/gfx/set_watch0.png" width=20 height=20>
		</div></div>
				<div style="margin-left:10px; cursor:pointer"
	onclick="toggle_set_button('rate_199932_watch', 199932, 'watch', 12);">Subscribe to this Thread<br><span style="color:#999;font-size:9pt">
			(Receive email notifications)</span></div>	</div>
		  </div><div style="  margin:2px;">
			<div style="padding:4px; display:flex; background-color:#444;">
	<div style="display:flex; align-items: center; cursor:pointer;"
		class="rate_199932_pinned"
		
	
			onclick="window.alert('Please log in first.')">
	<div 
		style="display:table; width:20px; height:20px"
		title=""
		class="i_rate_199932_pinned"
	>
			<img src="/gfx/set_pinned0.png" width=20 height=20>
		</div></div>
				<div style="margin-left:10px; cursor:pointer"
	onclick="toggle_set_button('rate_199932_pinned', 199932, 'pinned', 10);">Pin To Profile</div>	</div>
		  </div></div></div><br><div style="max-width:880px"><div style="min-height:44px;"><p><div style="display:table; margin:0px; padding:0px"><div id="philldemo2-0" class="playarea_0" 
			style="width:100%;
			">
		<div id="cart_player_hilldemo2-0" style="overflow:hidden; display:; width:740px; 
			max-width:95vw; height:640px; max-height:95vw; background-color:#111">

			<div class="dormant_player" id="cart_player_dormant_hilldemo2-0" style="">

				<div style="position:absolute; z-index:20; padding:8px; max-width:740px;">
					<div style="font-size:15pt">
						<a  href="https://www.lexaloffle.com/bbs/?pid=hilldemo2#p">hilldemo2</a>
					</div>				
					<div style="font-size:11pt; margin-top:4px">
						by <a  href="https://www.lexaloffle.com/bbs/?uid=100536">AlrtCypress</a>
					</div>					
				</div>
				
	
				<center><div id="dormant_label_container" style="display:; position:relative; background-color:#000;
									width:640; height:640; max-width:95vw; max-height:95vw; align-items:center;">


					<div style="display:flex; position:absolute; z-index:10; width:100%; height:100%; align-items:center;">
						
						<img style="cursor:pointer; width:80px; height:80px; margin:auto;"
						onClick="activate_p8_player('/play/pico8_0207.js', 'hilldemo2-0', '/bbs/cposts/hi/hilldemo2-0.p8.png', 'cart_player_hilldemo2-0', 'cart_player_dormant_hilldemo2-0');"
						src="/gfx/play80.png"/>
						
					</div>


					<img src="/bbs/thumbs/pico8_hilldemo2-0.png" style="opacity:0.7; width:100%; height:100%; ">

		
				</div></center>
			
			</div> <!-- dormant -->

		</div>
	<div style="display:table; width:100%; background-color:#222; padding-top:2px; padding-bottom:2px">
								<div class=desktop_div style="margin-top:4px;margin-left:8px;float:left;">
								<a href="/bbs/cposts/hi/hilldemo2-0.p8.png"><img src="/gfx/cart32.png" width=16 height=20></a>
								</div>
								
								<div style="margin-top:6px;margin-left:4px;float:left;">
								<font color=#999 size=1>
								
								<a title="Open Cartridge File" href="/bbs/cposts/hi/hilldemo2-0.p8.png">Cart</a> #hilldemo2-0

								| <span title="2026-11-26 17:52:56" >2026-11-26</span>

			 | 
	<a style="cursor:pointer;" 
	onclick='
 		
 		var el = document.getElementById("cartsrc_hilldemo2-0");
 		
 		if (el.style.display == "none")
		{
 			el.style.display = "";
			//print_cart_code("https://www.lexaloffle.com/bbs/cposts/hi/hilldemo2-0.p8.png", "cartsrc_hilldemo2-0");
		}
 		else
 			el.style.display = "none";
 		
		/*
 		microAjax("/bbs/snippet.php?cart_id=hilldemo2-0&src=1",
				function (retdata){
					var el = document.getElementById("cartsrc_hilldemo2-0");
					el.innerHTML = retdata;
					
				}
			);
		*/
 	'>
 	Code &#9661;</a>
	<span  class=desktop_div >
	|
	<a style="cursor:pointer;" 
	onclick='
 		
 		var el = document.getElementById("cartembed_hilldemo2-0");
 		
 		if (el.style.display == "none")
 			el.style.display = "";
 		else
 			el.style.display = "none";
 	'>
 	Embed &#9661;</a>
 	</span> | <span style="color:#777">No License</a> </div>
								
								<div class="desktop_div" style="float:right; margin-right:10px; margin-top:2px">
	<div style="display:flex; align-items: center; cursor:pointer;"
		class="rate_199932_fav"
		
	
			onclick="window.alert('Please log in first.')">
	<div 
		style="display:table; width:20px; height:20px"
		title="Add to your favourites collection"
		class="i_rate_199932_fav"
	>
			<img src="/gfx/set_fav0.png" width=20 height=20>
		</div></div></div>
								<div class="desktop_div" style="float:right; margin-right:10px; margin-top:2px">
	<div style="display:flex; align-items: center; cursor:pointer;"
		class="rate_199932_like"
		
	
			onclick="window.alert('Please log in first.')">
	<div 
		style="display:table; width:20px; height:20px"
		title="Give this post a star"
		class="i_rate_199932_like"
	>
			<img src="/gfx/set_like0.png" width=20 height=20>
		</div></div></div>
								
								</font></div></div></div>
 	<div style="max-width:740px; border:0px; margin:0px; padding:0px; background-color:#224; display:none" id="cartsrc_hilldemo2-0" >
	
		<iframe  loading="lazy" src="/bbs/snippet.php?cart_id=hilldemo2-0&src=1" style="width:100%; height:400px; border:none; overflow:hidden"></iframe>


	</div>
 	
	 	<div style="width:620px; display:none; background-color:#222;" id="cartembed_hilldemo2-0">
	
			<div style="padding:8px; display:table; color:#fff; width:100%">
				Copy and paste the snippet below into your HTML.
			</div> 
		
				<div style="padding:8px; display:table; color:#fab;">
					Note: This cartridge's settings do not allow embedded playback. A [Play at lexaloffle] link will be included instead.
				</div>
			
		
		<div style="padding:10px;">
		 	<textarea rows=5 class=lexinput  style="width:580px;height:50px;background-color:#fed;font-size:10pt;"><iframe src="https://www.lexaloffle.com/bbs/widget.php?pid=hilldemo2" allowfullscreen width="621" height="513" style="border:none; overflow:hidden"></iframe></textarea>
		</div>
		</div>
 	<br></p>
<p>LEFT, RIGHT, UP to move.<br />
Minimap in the corner<br />
You can fly infinitely</p>
<p>Previous versions<br />
<div><div><input type="button" value=" Show " onClick="if (this.parentNode.parentNode.getElementsByTagName('div')[1].getElementsByTagName('div')[0].style.display != '') { this.parentNode.parentNode.getElementsByTagName('div')[1].getElementsByTagName('div')[0].style.display = '';		this.innerText = ''; this.value = ' Hide '; } else { this.parentNode.parentNode.getElementsByTagName('div')[1].getElementsByTagName('div')[0].style.display = 'none'; this.innerText = ''; this.value = ' Show '; }"></div><div><div style="display: none;"><div style="display:table; margin:0px; padding:0px"><div id="ptorurareyu-0" class="playarea_0" 
			style="width:100%;
			">
		<div id="cart_player_torurareyu-0" style="overflow:hidden; display:; width:740px; 
			max-width:95vw; height:640px; max-height:95vw; background-color:#111">

			<div class="dormant_player" id="cart_player_dormant_torurareyu-0" style="">

				<div style="position:absolute; z-index:20; padding:8px; max-width:740px;">
					<div style="font-size:15pt">
						<a  href="https://www.lexaloffle.com/bbs/?pid=torurareyu#p">OverTheHillsBeta</a>
					</div>				
					<div style="font-size:11pt; margin-top:4px">
						by <a  href="https://www.lexaloffle.com/bbs/?uid=100536">AlrtCypress</a>
					</div>					
				</div>
				
	
				<center><div id="dormant_label_container" style="display:; position:relative; background-color:#000;
									width:640; height:640; max-width:95vw; max-height:95vw; align-items:center;">


					<div style="display:flex; position:absolute; z-index:10; width:100%; height:100%; align-items:center;">
						
						<img style="cursor:pointer; width:80px; height:80px; margin:auto;"
						onClick="activate_p8_player('/play/pico8_0207.js', 'torurareyu-0', '/bbs/cposts/to/torurareyu-0.p8.png', 'cart_player_torurareyu-0', 'cart_player_dormant_torurareyu-0');"
						src="/gfx/play80.png"/>
						
					</div>


					<img src="/bbs/thumbs/pico8_torurareyu-0.png" style="opacity:0.7; width:100%; height:100%; ">

		
				</div></center>
			
			</div> <!-- dormant -->

		</div>
	<div style="display:table; width:100%; background-color:#222; padding-top:2px; padding-bottom:2px">
								<div class=desktop_div style="margin-top:4px;margin-left:8px;float:left;">
								<a href="/bbs/cposts/to/torurareyu-0.p8.png"><img src="/gfx/cart32.png" width=16 height=20></a>
								</div>
								
								<div style="margin-top:6px;margin-left:4px;float:left;">
								<font color=#999 size=1>
								
								<a title="Open Cartridge File" href="/bbs/cposts/to/torurareyu-0.p8.png">Cart</a> #torurareyu-0

								| <span title="2026-11-26 02:43:02" >2026-11-26</span>

			 | 
	<a style="cursor:pointer;" 
	onclick='
 		
 		var el = document.getElementById("cartsrc_torurareyu-0");
 		
 		if (el.style.display == "none")
		{
 			el.style.display = "";
			//print_cart_code("https://www.lexaloffle.com/bbs/cposts/to/torurareyu-0.p8.png", "cartsrc_torurareyu-0");
		}
 		else
 			el.style.display = "none";
 		
		/*
 		microAjax("/bbs/snippet.php?cart_id=torurareyu-0&src=1",
				function (retdata){
					var el = document.getElementById("cartsrc_torurareyu-0");
					el.innerHTML = retdata;
					
				}
			);
		*/
 	'>
 	Code &#9661;</a>
	<span  class=desktop_div >
	|
	<a style="cursor:pointer;" 
	onclick='
 		
 		var el = document.getElementById("cartembed_torurareyu-0");
 		
 		if (el.style.display == "none")
 			el.style.display = "";
 		else
 			el.style.display = "none";
 	'>
 	Embed &#9661;</a>
 	</span> | <span style="color:#777">No License</a> </div>
								
								<div class="desktop_div" style="float:right; margin-right:10px; margin-top:2px">
	<div style="display:flex; align-items: center; cursor:pointer;"
		class="rate_199932_fav"
		
	
			onclick="window.alert('Please log in first.')">
	<div 
		style="display:table; width:20px; height:20px"
		title="Add to your favourites collection"
		class="i_rate_199932_fav"
	>
			<img src="/gfx/set_fav0.png" width=20 height=20>
		</div></div></div>
								<div class="desktop_div" style="float:right; margin-right:10px; margin-top:2px">
	<div style="display:flex; align-items: center; cursor:pointer;"
		class="rate_199932_like"
		
	
			onclick="window.alert('Please log in first.')">
	<div 
		style="display:table; width:20px; height:20px"
		title="Give this post a star"
		class="i_rate_199932_like"
	>
			<img src="/gfx/set_like0.png" width=20 height=20>
		</div></div></div>
								
								</font></div></div></div>
 	<div style="max-width:740px; border:0px; margin:0px; padding:0px; background-color:#224; display:none" id="cartsrc_torurareyu-0" >
	
		<iframe  loading="lazy" src="/bbs/snippet.php?cart_id=torurareyu-0&src=1" style="width:100%; height:400px; border:none; overflow:hidden"></iframe>


	</div>
 	
	 	<div style="width:620px; display:none; background-color:#222;" id="cartembed_torurareyu-0">
	
			<div style="padding:8px; display:table; color:#fff; width:100%">
				Copy and paste the snippet below into your HTML.
			</div> 
		
				<div style="padding:8px; display:table; color:#fab;">
					Note: This cartridge's settings do not allow embedded playback. A [Play at lexaloffle] link will be included instead.
				</div>
			
		
		<div style="padding:10px;">
		 	<textarea rows=5 class=lexinput  style="width:580px;height:50px;background-color:#fed;font-size:10pt;"><iframe src="https://www.lexaloffle.com/bbs/widget.php?pid=torurareyu" allowfullscreen width="621" height="513" style="border:none; overflow:hidden"></iframe></textarea>
		</div>
		</div>
 	<br></div></div></div></p></div><div style="display:table; margin-bottom:8px; margin-top: 8px"><a href="/bbs/?cat=7#tag=demo"><span class="tag">demo</span></a> <a href="/bbs/?cat=7#tag=grass"><span class="tag">grass</span></a> <a href="/bbs/?cat=7#tag=hills"><span class="tag">hills</span></a> <a href="/bbs/?cat=7#tag=procedural"><span class="tag">procedural</span></a> </div>
			<div class=form_button style="float:left; margin-right:12px; margin-bottom:-10px" 
				onclick="toggle_set_button('rate_199932_like', 199932, 'like', 1);"
			>
				
	<div style="display:flex; align-items: center; cursor:pointer;"
		class="rate_199932_like"
		
	
			onclick="window.alert('Please log in first.')">
	<div 
		style="display:table; width:20px; height:20px"
		title="Give this post a star"
		class="i_rate_199932_like"
	>
			<img src="/gfx/set_like0.png" width=20 height=20>
		</div></div>
			</div>
		
			<div class=form_button style="float:left; margin-right:12px; margin-bottom:-10px" 
				onclick="toggle_set_button('rate_199932_fav', 199932, 'fav', 2);"
			>
				
	<div style="display:flex; align-items: center; cursor:pointer;"
		class="rate_199932_fav"
		
	
			onclick="window.alert('Please log in first.')">
	<div 
		style="display:table; width:20px; height:20px"
		title="Add to your favourites collection"
		class="i_rate_199932_fav"
	>
			<img src="/gfx/set_fav0.png" width=20 height=20>
		</div></div>
			</div>
		<a href="/bbs/?tid=160754#comments">
			<div class=form_button style="float:left; margin-right:12px; margin-bottom:-10px" >
				<img src="/gfx/i_discuss1.png" style="width:18px; height:16px; margin-right:8px; padding-top:2px; margin-bottom:-2px">
				0 comments
			</div>
		</a>
		</div></div></div></div></div><br><div style="width:100%; height:1px; background-color:#555; margin-bottom:10px"></div><div style="display:block; width:100%; max-width:100%;
			padding-bottom:0px;  margin-bottom:0px; margin-bottom:-16px; padding-bottom:0px "><div id=p style="padding:8px; display:block;"><div id=p199931 style="display:flex; 
		min-width:240px; margin-bottom:16px; 
		"><div class="desktop_div"
			style=" margin-right:16px; padding-top:6px; min-width:72px; padding-right:8px; ">
			<center><a href=/bbs/?uid=114072><img class=avatar width=64 height=64 src="/media/114072/candle_in_the_mirror.png">
			<br>
		</a><div style="min-width:54px; max-width:66px; display:table"><a target=_home href="https://aspenni.neocities.org" class=social_button>
	<img src="/gfx/so_home.png" width=16 height=16 
		style="float:left; margin-left:4px; margin-top:0px; margin-bottom:4px">
	</a><a target=_youtube href="https://youtube.com/@aspensc" class=social_button>
	<img src="/gfx/so_youtube.png" width=16 height=16 
		style="float:left; margin-left:4px; margin-top:0px; margin-bottom:4px">
	</a></div> 
			</center>
			</div><div style="width:100%;"><div style="display:flex; width:100%; justify-content: space-between;"><div><div style="font-size:32px; color:#ccc;"><a href="/bbs/?tid=160753">Nyan Cat!!!</a></div><div style="display:table;color:#49f;font-size:10pt">
	<a href="/bbs/?uid=114072"><b style="color:#fff;font-size:12pt">Amity</b></a>
	 &#8226; <a class="mobile_div" title="2026-11-26 02:35" href="/bbs/?pid=199931#p" style="color:#f8a">2026-11-26</a><a class="desktop_div" title="2026-11-26 02:35" href="/bbs/?pid=199931#p" style="color:#f8a">2026-11-26 02:35</a> &#8226; <div class=breadcrumbs style="display:inline; margin-left:0px; margin-top:4px"><div class=desktop_div><a href="/bbs">BBS</a>></div><a href="/bbs/?cat=7"> PICO-8</a>><a href="/bbs/?cat=7#sub=2"style="color:#fff">Cartridges</a></div></div></div><div style="max-width:64px; margin-left:4px"><div style="display:table; min-width:48px; min-height:48px">
		<div style=" margin:2px; background-color:#444;"><center>
				<div style="padding:8px; padding-left:8px; padding-right:8px;
					background-color:#444; display:table; cursor:pointer;
					"
				onClick="
					el1 = document.getElementById('set_extra_199931');
					if (toggle_visible(el1))
						install_dismisser(el1);
				">
					<img src="/gfx/top_drop.png" style="min-width:12px">
				</div> </center>  
		</div>
	
		</div>
	</div></div>
		<div id="set_extra_199931" style="display:none; float:right; width:288px; position:relative; top:34px; left:34px;
		"  >
		<div style=" padding:8px; background-color:#444;
			position:absolute; width:288px; 
			z-index: 300;
			box-shadow: -14px 14px 16px rgba(0.2, 0.0, 0.4, 0.1);
			"><div style="  margin:2px;">
			<div style="padding:4px; display:flex; background-color:#444;">
	<div style="display:flex; align-items: center; cursor:pointer;"
		class="rate_199931_watch"
		
	
			onclick="window.alert('Please log in first.')">
	<div 
		style="display:table; width:20px; height:20px"
		title=""
		class="i_rate_199931_watch"
	>
			<img src="/gfx/set_watch0.png" width=20 height=20>
		</div></div>
				<div style="margin-left:10px; cursor:pointer"
	onclick="toggle_set_button('rate_199931_watch', 199931, 'watch', 12);">Subscribe to this Thread<br><span style="color:#999;font-size:9pt">
			(Receive email notifications)</span></div>	</div>
		  </div><div style="  margin:2px;">
			<div style="padding:4px; display:flex; background-color:#444;">
	<div style="display:flex; align-items: center; cursor:pointer;"
		class="rate_199931_pinned"
		
	
			onclick="window.alert('Please log in first.')">
	<div 
		style="display:table; width:20px; height:20px"
		title=""
		class="i_rate_199931_pinned"
	>
			<img src="/gfx/set_pinned0.png" width=20 height=20>
		</div></div>
				<div style="margin-left:10px; cursor:pointer"
	onclick="toggle_set_button('rate_199931_pinned', 199931, 'pinned', 10);">Pin To Profile</div>	</div>
		  </div></div></div><br><div style="max-width:880px"><div style="min-height:44px;"><p><div style="display:table; margin:0px; padding:0px"><div id="pnyan_cat-0" class="playarea_0" 
			style="width:100%;
			">
		<div id="cart_player_nyan_cat-0" style="overflow:hidden; display:; width:740px; 
			max-width:95vw; height:640px; max-height:95vw; background-color:#111">

			<div class="dormant_player" id="cart_player_dormant_nyan_cat-0" style="">

				<div style="position:absolute; z-index:20; padding:8px; max-width:740px;">
					<div style="font-size:15pt">
						<a  href="https://www.lexaloffle.com/bbs/?pid=nyan_cat#p">nyan_cat</a>
					</div>				
					<div style="font-size:11pt; margin-top:4px">
						by <a  href="https://www.lexaloffle.com/bbs/?uid=114072">Amity</a>
					</div>					
				</div>
				
	
				<center><div id="dormant_label_container" style="display:; position:relative; background-color:#000;
									width:640; height:640; max-width:95vw; max-height:95vw; align-items:center;">


					<div style="display:flex; position:absolute; z-index:10; width:100%; height:100%; align-items:center;">
						
						<img style="cursor:pointer; width:80px; height:80px; margin:auto;"
						onClick="activate_p8_player('/play/pico8_0207.js', 'nyan_cat-0', '/bbs/cposts/ny/nyan_cat-0.p8.png', 'cart_player_nyan_cat-0', 'cart_player_dormant_nyan_cat-0');"
						src="/gfx/play80.png"/>
						
					</div>


					<img src="/bbs/thumbs/pico8_nyan_cat-0.png" style="opacity:0.7; width:100%; height:100%; ">

		
				</div></center>
			
			</div> <!-- dormant -->

		</div>
	<div style="display:table; width:100%; background-color:#222; padding-top:2px; padding-bottom:2px">
								<div class=desktop_div style="margin-top:4px;margin-left:8px;float:left;">
								<a href="/bbs/cposts/ny/nyan_cat-0.p8.png"><img src="/gfx/cart32.png" width=16 height=20></a>
								</div>
								
								<div style="margin-top:6px;margin-left:4px;float:left;">
								<font color=#999 size=1>
								
								<a title="Open Cartridge File" href="/bbs/cposts/ny/nyan_cat-0.p8.png">Cart</a> #nyan_cat-0

								| <span title="2026-11-26 02:15:15" >2026-11-26</span>

			 | 
	<a style="cursor:pointer;" 
	onclick='
 		
 		var el = document.getElementById("cartsrc_nyan_cat-0");
 		
 		if (el.style.display == "none")
		{
 			el.style.display = "";
			//print_cart_code("https://www.lexaloffle.com/bbs/cposts/ny/nyan_cat-0.p8.png", "cartsrc_nyan_cat-0");
		}
 		else
 			el.style.display = "none";
 		
		/*
 		microAjax("/bbs/snippet.php?cart_id=nyan_cat-0&src=1",
				function (retdata){
					var el = document.getElementById("cartsrc_nyan_cat-0");
					el.innerHTML = retdata;
					
				}
			);
		*/
 	'>
 	Code &#9661;</a>
	<span  class=desktop_div >
	|
	<a style="cursor:pointer;" 
	onclick='
 		
 		var el = document.getElementById("cartembed_nyan_cat-0");
 		
 		if (el.style.display == "none")
 			el.style.display = "";
 		else
 			el.style.display = "none";
 	'>
 	Embed &#9661;</a>
 	</span> | <span class="desktop_div" style="color:#666">License:</span> <a target=_cc4 href="https://creativecommons.org/licenses/by-nc-sa/4.0/" style="color:#aaa">CC4-BY-NC-SA</a></div>
								
								<div class="desktop_div" style="float:right; margin-right:10px; margin-top:2px">
	<div style="display:flex; align-items: center; cursor:pointer;"
		class="rate_199931_fav"
		
	
			onclick="window.alert('Please log in first.')">
	<div 
		style="display:table; width:20px; height:20px"
		title="Add to your favourites collection"
		class="i_rate_199931_fav"
	>
			<img src="/gfx/set_fav0.png" width=20 height=20>
		</div></div></div>
								<div class="desktop_div" style="float:right; margin-right:10px; margin-top:2px">
	<div style="display:flex; align-items: center; cursor:pointer;"
		class="rate_199931_like"
		
	
			onclick="window.alert('Please log in first.')">
	<div 
		style="display:table; width:20px; height:20px"
		title="Give this post a star"
		class="i_rate_199931_like"
	>
			<img src="/gfx/set_like0.png" width=20 height=20>
		</div><div style="margin-left:4px; margin-right:6px; margin-top:2px; font-size:9pt; color:#999">3</div></div></div>
								
								</font></div></div></div>
 	<div style="max-width:740px; border:0px; margin:0px; padding:0px; background-color:#224; display:none" id="cartsrc_nyan_cat-0" >
	
		<iframe  loading="lazy" src="/bbs/snippet.php?cart_id=nyan_cat-0&src=1" style="width:100%; height:400px; border:none; overflow:hidden"></iframe>


	</div>
 	
	 	<div style="width:620px; display:none; background-color:#222;" id="cartembed_nyan_cat-0">
	
			<div style="padding:8px; display:table; color:#fff; width:100%">
				Copy and paste the snippet below into your HTML.
			</div> 
		
				<div style="padding:8px; display:table; color:#fab;">
					Note: This cartridge's settings do not allow embedded playback. A [Play at lexaloffle] link will be included instead.
				</div>
			
		
		<div style="padding:10px;">
		 	<textarea rows=5 class=lexinput  style="width:580px;height:50px;background-color:#fed;font-size:10pt;"><iframe src="https://www.lexaloffle.com/bbs/widget.php?pid=nyan_cat" allowfullscreen width="621" height="513" style="border:none; overflow:hidden"></iframe></textarea>
		</div>
		</div>
 	<br></p>
<h1>NYAN CAT IN PICO-8 OMG!!!</h1>
<p>I made Nyan Cat in PICO-8, yo!<br />
I know, I know, a revolution!</p>
<p>&THORN;is was an afternoon project (technically two evenings and a morning, but whatever). It spawned from me seeing Nyan Cat in the wild, and having the idea to draw her in PICO-8.</p>
<p>So I picked out colours for a custom palette, I drew the sprite-, jeez might as well add Tac Nayn too!<br />
But my kitties aren't animated! Animate the kitties. Render stars as animated particles in the background.<br />
Add controls to move the kitties, yes! Give them their cute rainbow trails! YES!<br />
WHAT'S NYAN CAT WI&THORN;OUT HER MUSIC??? TEDIOUSLY TRANSCRIBE NYAN CAT MUSIC FROM A MIDI IN LMMS INTO PICO-8 WHILE ALSO BEING EFFICIENT WI&THORN; MEMORY!!!! SHOULD I GO AHEAD AND TURN &THORN;IS INTO A FULL ON GAME?!! OMG &THORN;IS IS GORGEOUS!! AHHHH!!</p>
<p><a href="/bbs/?pid=199931#p"> <span style="font-size: 16px;"><span style="color: #ffaabb;"> [ Continue Reading.. ] </span></span> </a></p></div><div style="display:table; margin-bottom:8px; margin-top: 8px"><a href="/bbs/?cat=7#tag=nyan"><span class="tag">nyan</span></a> <a href="/bbs/?cat=7#tag=cat"><span class="tag">cat</span></a> </div>
			<div class=form_button style="float:left; margin-right:12px; margin-bottom:-10px" 
				onclick="toggle_set_button('rate_199931_like', 199931, 'like', 1);"
			>
				
	<div style="display:flex; align-items: center; cursor:pointer;"
		class="rate_199931_like"
		
	
			onclick="window.alert('Please log in first.')">
	<div 
		style="display:table; width:20px; height:20px"
		title="Give this post a star"
		class="i_rate_199931_like"
	>
			<img src="/gfx/set_like0.png" width=20 height=20>
		</div><div style="margin-left:4px; margin-right:6px; margin-top:2px; font-size:9pt; color:#999">3</div></div>
			</div>
		
			<div class=form_button style="float:left; margin-right:12px; margin-bottom:-10px" 
				onclick="toggle_set_button('rate_199931_fav', 199931, 'fav', 2);"
			>
				
	<div style="display:flex; align-items: center; cursor:pointer;"
		class="rate_199931_fav"
		
	
			onclick="window.alert('Please log in first.')">
	<div 
		style="display:table; width:20px; height:20px"
		title="Add to your favourites collection"
		class="i_rate_199931_fav"
	>
			<img src="/gfx/set_fav0.png" width=20 height=20>
		</div></div>
			</div>
		<a href="/bbs/?tid=160753#comments">
			<div class=form_button style="float:left; margin-right:12px; margin-bottom:-10px" >
				<img src="/gfx/i_discuss1.png" style="width:18px; height:16px; margin-right:8px; padding-top:2px; margin-bottom:-2px">
				0 comments
			</div>
		</a>
		</div></div></div></div></div><br><div style="width:100%; height:1px; background-color:#555; margin-bottom:10px"></div><div style="display:block; width:100%; max-width:100%;
			padding-bottom:0px;  margin-bottom:0px; margin-bottom:-16px; padding-bottom:0px "><div id=p style="padding:8px; display:block;"><div id=p199930 style="display:flex; 
		min-width:240px; margin-bottom:16px; 
		"><div class="desktop_div"
			style=" margin-right:16px; padding-top:6px; min-width:72px; padding-right:8px; ">
			<center><a href=/bbs/?uid=155764><img class=avatar width=64 height=64 src="/bimg/pi/pi20.png">
			<br>
		</a><div style="min-width:54px; max-width:66px; display:table"></div> 
			</center>
			</div><div style="width:100%;"><div style="display:flex; width:100%; justify-content: space-between;"><div><div style="font-size:32px; color:#ccc;"><a href="/bbs/?tid=160752">Progress Quest | A PICO-8 Port</a></div><div style="display:table;color:#49f;font-size:10pt">
	<a href="/bbs/?uid=155764"><b style="color:#fff;font-size:12pt">PicoDemakery</b></a>
	 &#8226; <a class="mobile_div" title="2026-11-26 02:26   *edited 2026-11-26 22:08" href="/bbs/?pid=199930#p" style="color:#f8a">2026-11-26*</a><a class="desktop_div" title="2026-11-26 02:26   *edited 2026-11-26 22:08" href="/bbs/?pid=199930#p" style="color:#f8a">2026-11-26 02:26*</a> &#8226; <div class=breadcrumbs style="display:inline; margin-left:0px; margin-top:4px"><div class=desktop_div><a href="/bbs">BBS</a>></div><a href="/bbs/?cat=7"> PICO-8</a>><a href="/bbs/?cat=7#sub=2"style="color:#fff">Cartridges</a></div></div></div><div style="max-width:64px; margin-left:4px"><div style="display:table; min-width:48px; min-height:48px">
		<div style=" margin:2px; background-color:#444;"><center>
				<div style="padding:8px; padding-left:8px; padding-right:8px;
					background-color:#444; display:table; cursor:pointer;
					"
				onClick="
					el1 = document.getElementById('set_extra_199930');
					if (toggle_visible(el1))
						install_dismisser(el1);
				">
					<img src="/gfx/top_drop.png" style="min-width:12px">
				</div> </center>  
		</div>
	
		</div>
	</div></div>
		<div id="set_extra_199930" style="display:none; float:right; width:288px; position:relative; top:34px; left:34px;
		"  >
		<div style=" padding:8px; background-color:#444;
			position:absolute; width:288px; 
			z-index: 300;
			box-shadow: -14px 14px 16px rgba(0.2, 0.0, 0.4, 0.1);
			"><div style="  margin:2px;">
			<div style="padding:4px; display:flex; background-color:#444;">
	<div style="display:flex; align-items: center; cursor:pointer;"
		class="rate_199930_watch"
		
	
			onclick="window.alert('Please log in first.')">
	<div 
		style="display:table; width:20px; height:20px"
		title=""
		class="i_rate_199930_watch"
	>
			<img src="/gfx/set_watch0.png" width=20 height=20>
		</div></div>
				<div style="margin-left:10px; cursor:pointer"
	onclick="toggle_set_button('rate_199930_watch', 199930, 'watch', 12);">Subscribe to this Thread<br><span style="color:#999;font-size:9pt">
			(Receive email notifications)</span></div>	</div>
		  </div><div style="  margin:2px;">
			<div style="padding:4px; display:flex; background-color:#444;">
	<div style="display:flex; align-items: center; cursor:pointer;"
		class="rate_199930_pinned"
		
	
			onclick="window.alert('Please log in first.')">
	<div 
		style="display:table; width:20px; height:20px"
		title=""
		class="i_rate_199930_pinned"
	>
			<img src="/gfx/set_pinned0.png" width=20 height=20>
		</div></div>
				<div style="margin-left:10px; cursor:pointer"
	onclick="toggle_set_button('rate_199930_pinned', 199930, 'pinned', 10);">Pin To Profile</div>	</div>
		  </div></div></div><br><div style="max-width:880px"><div style="min-height:44px;"><p><div style="display:table; margin:0px; padding:0px"><div id="pprogress_quest_a_pico_8_port-0" class="playarea_0" 
			style="width:100%;
			">
		<div id="cart_player_progress_quest_a_pico_8_port-0" style="overflow:hidden; display:; width:740px; 
			max-width:95vw; height:640px; max-height:95vw; background-color:#111">

			<div class="dormant_player" id="cart_player_dormant_progress_quest_a_pico_8_port-0" style="">

				<div style="position:absolute; z-index:20; padding:8px; max-width:740px;">
					<div style="font-size:15pt">
						<a  href="https://www.lexaloffle.com/bbs/?pid=progress_quest_a_pico_8_port#p">progress_quest_a_pico_8_port</a>
					</div>				
					<div style="font-size:11pt; margin-top:4px">
						by <a  href="https://www.lexaloffle.com/bbs/?uid=155764">PicoDemakery</a>
					</div>					
				</div>
				
	
				<center><div id="dormant_label_container" style="display:; position:relative; background-color:#000;
									width:640; height:640; max-width:95vw; max-height:95vw; align-items:center;">


					<div style="display:flex; position:absolute; z-index:10; width:100%; height:100%; align-items:center;">
						
						<img style="cursor:pointer; width:80px; height:80px; margin:auto;"
						onClick="activate_p8_player('/play/pico8_0207.js', 'progress_quest_a_pico_8_port-0', '/bbs/cposts/pr/progress_quest_a_pico_8_port-0.p8.png', 'cart_player_progress_quest_a_pico_8_port-0', 'cart_player_dormant_progress_quest_a_pico_8_port-0');"
						src="/gfx/play80.png"/>
						
					</div>


					<img src="/bbs/thumbs/pico8_progress_quest_a_pico_8_port-0.png" style="opacity:0.7; width:100%; height:100%; ">

		
				</div></center>
			
			</div> <!-- dormant -->

		</div>
	<div style="display:table; width:100%; background-color:#222; padding-top:2px; padding-bottom:2px">
								<div class=desktop_div style="margin-top:4px;margin-left:8px;float:left;">
								<a href="/bbs/cposts/pr/progress_quest_a_pico_8_port-0.p8.png"><img src="/gfx/cart32.png" width=16 height=20></a>
								</div>
								
								<div style="margin-top:6px;margin-left:4px;float:left;">
								<font color=#999 size=1>
								
								<a title="Open Cartridge File" href="/bbs/cposts/pr/progress_quest_a_pico_8_port-0.p8.png">Cart</a> #progress_quest_a_pico_8_port-0

								| <span title="2026-11-26 01:49:15" >2026-11-26</span>

			 | 
	<a style="cursor:pointer;" 
	onclick='
 		
 		var el = document.getElementById("cartsrc_progress_quest_a_pico_8_port-0");
 		
 		if (el.style.display == "none")
		{
 			el.style.display = "";
			//print_cart_code("https://www.lexaloffle.com/bbs/cposts/pr/progress_quest_a_pico_8_port-0.p8.png", "cartsrc_progress_quest_a_pico_8_port-0");
		}
 		else
 			el.style.display = "none";
 		
		/*
 		microAjax("/bbs/snippet.php?cart_id=progress_quest_a_pico_8_port-0&src=1",
				function (retdata){
					var el = document.getElementById("cartsrc_progress_quest_a_pico_8_port-0");
					el.innerHTML = retdata;
					
				}
			);
		*/
 	'>
 	Code &#9661;</a>
	<span  class=desktop_div >
	|
	<a style="cursor:pointer;" 
	onclick='
 		
 		var el = document.getElementById("cartembed_progress_quest_a_pico_8_port-0");
 		
 		if (el.style.display == "none")
 			el.style.display = "";
 		else
 			el.style.display = "none";
 	'>
 	Embed &#9661;</a>
 	</span> | <span class="desktop_div" style="color:#666">License:</span> <a target=_cc4 href="https://creativecommons.org/licenses/by-nc-sa/4.0/" style="color:#aaa">CC4-BY-NC-SA</a></div>
								
								<div class="desktop_div" style="float:right; margin-right:10px; margin-top:2px">
	<div style="display:flex; align-items: center; cursor:pointer;"
		class="rate_199930_fav"
		
	
			onclick="window.alert('Please log in first.')">
	<div 
		style="display:table; width:20px; height:20px"
		title="Add to your favourites collection"
		class="i_rate_199930_fav"
	>
			<img src="/gfx/set_fav0.png" width=20 height=20>
		</div></div></div>
								<div class="desktop_div" style="float:right; margin-right:10px; margin-top:2px">
	<div style="display:flex; align-items: center; cursor:pointer;"
		class="rate_199930_like"
		
	
			onclick="window.alert('Please log in first.')">
	<div 
		style="display:table; width:20px; height:20px"
		title="Give this post a star"
		class="i_rate_199930_like"
	>
			<img src="/gfx/set_like0.png" width=20 height=20>
		</div><div style="margin-left:4px; margin-right:6px; margin-top:2px; font-size:9pt; color:#999">3</div></div></div>
								
								</font></div></div></div>
 	<div style="max-width:740px; border:0px; margin:0px; padding:0px; background-color:#224; display:none" id="cartsrc_progress_quest_a_pico_8_port-0" >
	
		<iframe  loading="lazy" src="/bbs/snippet.php?cart_id=progress_quest_a_pico_8_port-0&src=1" style="width:100%; height:400px; border:none; overflow:hidden"></iframe>


	</div>
 	
	 	<div style="width:620px; display:none; background-color:#222;" id="cartembed_progress_quest_a_pico_8_port-0">
	
			<div style="padding:8px; display:table; color:#fff; width:100%">
				Copy and paste the snippet below into your HTML.
			</div> 
		
		
		<div style="padding:10px;">
		 	<textarea rows=5 class=lexinput  style="width:580px;height:50px;background-color:#fed;font-size:10pt;"><iframe src="https://www.lexaloffle.com/bbs/widget.php?pid=progress_quest_a_pico_8_port" allowfullscreen width="621" height="513" style="border:none; overflow:hidden"></iframe></textarea>
		</div>
		</div>
 	<br></p>
<p>I've spent the last two weeks porting the infamous 0-player RPG game <a href="https://progressquest.com/">Progress Quest</a> to PICO-8.</p>
<p>For those who don't know, <a href="https://progressquest.com">Progress Quest</a> is a classic idle RPG game created by Eric Fredricksen, originally intended as a parody of MMORPG games. I've known about it for a while and after taking a look at the source I figured it's probably small enough to port to PICO-8, so I did.</p>
<p>This project is a line-by-line port, so you should be able to open the same function in Pascal and Lua and follow the logic. Luckily there isn't much meaningful difference between the two languages, it was basically just translating the syntax.</p>
<p><a href="/bbs/?pid=199930#p"> <span style="font-size: 16px;"><span style="color: #ffaabb;"> [ Continue Reading.. ] </span></span> </a></p></div><div style="display:table; margin-bottom:8px; margin-top: 8px"><a href="/bbs/?cat=7#tag=rpg"><span class="tag">rpg</span></a> <a href="/bbs/?cat=7#tag=progress-quest"><span class="tag">progress-quest</span></a> <a href="/bbs/?cat=7#tag=port"><span class="tag">port</span></a> <a href="/bbs/?cat=7#tag=idle"><span class="tag">idle</span></a> </div>
			<div class=form_button style="float:left; margin-right:12px; margin-bottom:-10px" 
				onclick="toggle_set_button('rate_199930_like', 199930, 'like', 1);"
			>
				
	<div style="display:flex; align-items: center; cursor:pointer;"
		class="rate_199930_like"
		
	
			onclick="window.alert('Please log in first.')">
	<div 
		style="display:table; width:20px; height:20px"
		title="Give this post a star"
		class="i_rate_199930_like"
	>
			<img src="/gfx/set_like0.png" width=20 height=20>
		</div><div style="margin-left:4px; margin-right:6px; margin-top:2px; font-size:9pt; color:#999">3</div></div>
			</div>
		
			<div class=form_button style="float:left; margin-right:12px; margin-bottom:-10px" 
				onclick="toggle_set_button('rate_199930_fav', 199930, 'fav', 2);"
			>
				
	<div style="display:flex; align-items: center; cursor:pointer;"
		class="rate_199930_fav"
		
	
			onclick="window.alert('Please log in first.')">
	<div 
		style="display:table; width:20px; height:20px"
		title="Add to your favourites collection"
		class="i_rate_199930_fav"
	>
			<img src="/gfx/set_fav0.png" width=20 height=20>
		</div></div>
			</div>
		<a href="/bbs/?tid=160752#comments">
			<div class=form_button style="float:left; margin-right:12px; margin-bottom:-10px" >
				<img src="/gfx/i_discuss1.png" style="width:18px; height:16px; margin-right:8px; padding-top:2px; margin-bottom:-2px">
				4 comments
			</div>
		</a>
		<a href="/bbs/?uid=82211" title="RealShadowCaster" style="height:40px">
						<img loading="lazy"  src="/media/82211/7_realshadowcaster.png" class=avatar_tiny style="float:left; width:32px; height:32px; margin-right:4px; margin-top:14px;"></a><a href="/bbs/?uid=155764" title="PicoDemakery" style="height:40px">
						<img loading="lazy"  src="/bimg/pi/pi20.png" class=avatar_tiny style="float:left; width:32px; height:32px; margin-right:4px; margin-top:14px;"></a><a href="/bbs/?uid=60537" title="lastofavari" style="height:40px">
						<img loading="lazy"  src="/media/60537/3_lastofavari-avatar-v1.jpg" class=avatar_tiny style="float:left; width:32px; height:32px; margin-right:4px; margin-top:14px;"></a></div></div></div></div></div><br><div style="width:100%; height:1px; background-color:#555; margin-bottom:10px"></div><div style="display:block; width:100%; max-width:100%;
			padding-bottom:0px;  margin-bottom:0px; margin-bottom:-16px; padding-bottom:0px "><div id=p style="padding:8px; display:block;"><div id=p199923 style="display:flex; 
		min-width:240px; margin-bottom:16px; 
		"><div class="desktop_div"
			style=" margin-right:16px; padding-top:6px; min-width:72px; padding-right:8px; ">
			<center><a href=/bbs/?uid=131452><img class=avatar width=64 height=64 src="/media/131452/5_2026_11_25_016_Kleki.png">
			<br>
		</a><div style="min-width:54px; max-width:66px; display:table"><a target=_twitter href="https://twitter.com/GMLobox" class=social_button>
	<img src="/gfx/so_twitter.png" width=16 height=16 
		style="float:left; margin-left:4px; margin-top:0px; margin-bottom:4px">
	</a><a target=_youtube href="https://youtube.com/GMLobox" class=social_button>
	<img src="/gfx/so_youtube.png" width=16 height=16 
		style="float:left; margin-left:4px; margin-top:0px; margin-bottom:4px">
	</a><a target=_itch href="https://squishhxd.itch.io/" class=social_button>
	<img src="/gfx/so_itch.png" width=16 height=16 
		style="float:left; margin-left:4px; margin-top:0px; margin-bottom:4px">
	</a></div> 
			</center>
			</div><div style="width:100%;"><div style="display:flex; width:100%; justify-content: space-between;"><div><div style="font-size:32px; color:#ccc;"><a href="/bbs/?tid=160746">Walking Dude Demo (Entity&gt;Drob&gt;Sprite)</a></div><div style="display:table;color:#49f;font-size:10pt">
	<a href="/bbs/?uid=131452"><b style="color:#fff;font-size:12pt">SquishLad</b></a>
	 &#8226; <a class="mobile_div" title="2026-11-25 22:34" href="/bbs/?pid=199923#p" style="color:#f8a">2026-11-25</a><a class="desktop_div" title="2026-11-25 22:34" href="/bbs/?pid=199923#p" style="color:#f8a">2026-11-25 22:34</a> &#8226; <div class=breadcrumbs style="display:inline; margin-left:0px; margin-top:4px"><div class=desktop_div><a href="/bbs">BBS</a>></div><a href="/bbs/?cat=7"> PICO-8</a>><a href="/bbs/?cat=7#sub=9"style="color:#fff">Code Snippets</a></div></div></div><div style="max-width:64px; margin-left:4px"><div style="display:table; min-width:48px; min-height:48px">
		<div style=" margin:2px; background-color:#444;"><center>
				<div style="padding:8px; padding-left:8px; padding-right:8px;
					background-color:#444; display:table; cursor:pointer;
					"
				onClick="
					el1 = document.getElementById('set_extra_199923');
					if (toggle_visible(el1))
						install_dismisser(el1);
				">
					<img src="/gfx/top_drop.png" style="min-width:12px">
				</div> </center>  
		</div>
	
		</div>
	</div></div>
		<div id="set_extra_199923" style="display:none; float:right; width:288px; position:relative; top:34px; left:34px;
		"  >
		<div style=" padding:8px; background-color:#444;
			position:absolute; width:288px; 
			z-index: 300;
			box-shadow: -14px 14px 16px rgba(0.2, 0.0, 0.4, 0.1);
			"><div style="  margin:2px;">
			<div style="padding:4px; display:flex; background-color:#444;">
	<div style="display:flex; align-items: center; cursor:pointer;"
		class="rate_199923_watch"
		
	
			onclick="window.alert('Please log in first.')">
	<div 
		style="display:table; width:20px; height:20px"
		title=""
		class="i_rate_199923_watch"
	>
			<img src="/gfx/set_watch0.png" width=20 height=20>
		</div></div>
				<div style="margin-left:10px; cursor:pointer"
	onclick="toggle_set_button('rate_199923_watch', 199923, 'watch', 12);">Subscribe to this Thread<br><span style="color:#999;font-size:9pt">
			(Receive email notifications)</span></div>	</div>
		  </div><div style="  margin:2px;">
			<div style="padding:4px; display:flex; background-color:#444;">
	<div style="display:flex; align-items: center; cursor:pointer;"
		class="rate_199923_pinned"
		
	
			onclick="window.alert('Please log in first.')">
	<div 
		style="display:table; width:20px; height:20px"
		title=""
		class="i_rate_199923_pinned"
	>
			<img src="/gfx/set_pinned0.png" width=20 height=20>
		</div></div>
				<div style="margin-left:10px; cursor:pointer"
	onclick="toggle_set_button('rate_199923_pinned', 199923, 'pinned', 10);">Pin To Profile</div>	</div>
		  </div></div></div><br><div style="max-width:880px"><div style="min-height:44px;"><p><div style="display:table; margin:0px; padding:0px"><div id="ppabigotohi-0" class="playarea_0" 
			style="width:100%;
			">
		<div id="cart_player_pabigotohi-0" style="overflow:hidden; display:; width:740px; 
			max-width:95vw; height:640px; max-height:95vw; background-color:#111">

			<div class="dormant_player" id="cart_player_dormant_pabigotohi-0" style="">

				<div style="position:absolute; z-index:20; padding:8px; max-width:740px;">
					<div style="font-size:15pt">
						<a  href="https://www.lexaloffle.com/bbs/?pid=pabigotohi#p">Walking Dude Demo</a>
					</div>				
					<div style="font-size:11pt; margin-top:4px">
						by <a  href="https://www.lexaloffle.com/bbs/?uid=131452">SquishLad</a>
					</div>					
				</div>
				
	
				<center><div id="dormant_label_container" style="display:; position:relative; background-color:#000;
									width:640; height:640; max-width:95vw; max-height:95vw; align-items:center;">


					<div style="display:flex; position:absolute; z-index:10; width:100%; height:100%; align-items:center;">
						
						<img style="cursor:pointer; width:80px; height:80px; margin:auto;"
						onClick="activate_p8_player('/play/pico8_0207.js', 'pabigotohi-0', '/bbs/cposts/pa/pabigotohi-0.p8.png', 'cart_player_pabigotohi-0', 'cart_player_dormant_pabigotohi-0');"
						src="/gfx/play80.png"/>
						
					</div>


					<img src="/bbs/thumbs/pico8_pabigotohi-0.png" style="opacity:0.7; width:100%; height:100%; ">

		
				</div></center>
			
			</div> <!-- dormant -->

		</div>
	<div style="display:table; width:100%; background-color:#222; padding-top:2px; padding-bottom:2px">
								<div class=desktop_div style="margin-top:4px;margin-left:8px;float:left;">
								<a href="/bbs/cposts/pa/pabigotohi-0.p8.png"><img src="/gfx/cart32.png" width=16 height=20></a>
								</div>
								
								<div style="margin-top:6px;margin-left:4px;float:left;">
								<font color=#999 size=1>
								
								<a title="Open Cartridge File" href="/bbs/cposts/pa/pabigotohi-0.p8.png">Cart</a> #pabigotohi-0

								| <span title="2026-11-25 21:55:00" >2026-11-25</span>

			 | 
	<a style="cursor:pointer;" 
	onclick='
 		
 		var el = document.getElementById("cartsrc_pabigotohi-0");
 		
 		if (el.style.display == "none")
		{
 			el.style.display = "";
			//print_cart_code("https://www.lexaloffle.com/bbs/cposts/pa/pabigotohi-0.p8.png", "cartsrc_pabigotohi-0");
		}
 		else
 			el.style.display = "none";
 		
		/*
 		microAjax("/bbs/snippet.php?cart_id=pabigotohi-0&src=1",
				function (retdata){
					var el = document.getElementById("cartsrc_pabigotohi-0");
					el.innerHTML = retdata;
					
				}
			);
		*/
 	'>
 	Code &#9661;</a>
	<span  class=desktop_div >
	|
	<a style="cursor:pointer;" 
	onclick='
 		
 		var el = document.getElementById("cartembed_pabigotohi-0");
 		
 		if (el.style.display == "none")
 			el.style.display = "";
 		else
 			el.style.display = "none";
 	'>
 	Embed &#9661;</a>
 	</span> | <span class="desktop_div" style="color:#666">License:</span> <a target=_cc4 href="https://creativecommons.org/licenses/by-nc-sa/4.0/" style="color:#aaa">CC4-BY-NC-SA</a></div>
								
								<div class="desktop_div" style="float:right; margin-right:10px; margin-top:2px">
	<div style="display:flex; align-items: center; cursor:pointer;"
		class="rate_199923_fav"
		
	
			onclick="window.alert('Please log in first.')">
	<div 
		style="display:table; width:20px; height:20px"
		title="Add to your favourites collection"
		class="i_rate_199923_fav"
	>
			<img src="/gfx/set_fav0.png" width=20 height=20>
		</div></div></div>
								<div class="desktop_div" style="float:right; margin-right:10px; margin-top:2px">
	<div style="display:flex; align-items: center; cursor:pointer;"
		class="rate_199923_like"
		
	
			onclick="window.alert('Please log in first.')">
	<div 
		style="display:table; width:20px; height:20px"
		title="Give this post a star"
		class="i_rate_199923_like"
	>
			<img src="/gfx/set_like0.png" width=20 height=20>
		</div></div></div>
								
								</font></div></div></div>
 	<div style="max-width:740px; border:0px; margin:0px; padding:0px; background-color:#224; display:none" id="cartsrc_pabigotohi-0" >
	
		<iframe  loading="lazy" src="/bbs/snippet.php?cart_id=pabigotohi-0&src=1" style="width:100%; height:400px; border:none; overflow:hidden"></iframe>


	</div>
 	
	 	<div style="width:620px; display:none; background-color:#222;" id="cartembed_pabigotohi-0">
	
			<div style="padding:8px; display:table; color:#fff; width:100%">
				Copy and paste the snippet below into your HTML.
			</div> 
		
				<div style="padding:8px; display:table; color:#fab;">
					Note: This cartridge's settings do not allow embedded playback. A [Play at lexaloffle] link will be included instead.
				</div>
			
		
		<div style="padding:10px;">
		 	<textarea rows=5 class=lexinput  style="width:580px;height:50px;background-color:#fed;font-size:10pt;"><iframe src="https://www.lexaloffle.com/bbs/widget.php?pid=pabigotohi" allowfullscreen width="621" height="513" style="border:none; overflow:hidden"></iframe></textarea>
		</div>
		</div>
 	<br><br />
A basic demo with a guy standing in place while the map moves, wrapping seamlessly.<br />
The guy is quite big, yet he's still one &quot;object&quot;.</p>
<p><strong>This cart has three object classes, Entity (the processors), Drob (&quot;draw objects&quot;), and Sprite instances (the individual segments), as well as an animation table.</strong></p>
<h3>The code for the Sprite instance.</h3>
<div>
				<div class=scrollable_with_touch style="width:100%; max-width:800px; overflow:auto; margin-bottom:12px">
				<table style="width:100%" cellspacing=0 cellpadding=0>
				<tr><td background=/gfx/code_bg1.png width=16><div style="width:16px;display:block"></div></td>
				<td background=/gfx/code_bg0.png>
				<div style="font-family : courier; color: #000000; display:absolute; padding-left:10px;
				padding-top:4px; padding-bottom:4px;
				">
				<pre>function sprinst(x,y,n,w,h)
	local sp={}
-- x,y offset from object origin
	sp.xoff = x
	sp.yoff = y
-- spr draw
	sp.n = n
	sp.w = w or 1
	sp.h = h or 1
-- flip
	sp.fh = false
	sp.fv = false

	-- -- --
	function self.draw(ox,oy)
		spr(sp.n,ox+sp.xoff,oy+sp.yoff,sp.w,sp.h,sp.fh,sp.fv)
	end
	-- -- --

	return sp
end</pre></div></td>
		 		<td background=/gfx/code_bg1.png width=16><div style="width:16px;display:block"></div></td>
		 		</tr></table></div></div>
<h3>The code for Drobs.</h3>
<div>
				<div class=scrollable_with_touch style="width:100%; max-width:800px; overflow:auto; margin-bottom:12px">
				<table style="width:100%" cellspacing=0 cellpadding=0>
				<tr><td background=/gfx/code_bg1.png width=16><div style="width:16px;display:block"></div></td>
				<td background=/gfx/code_bg0.png>
				<div style="font-family : courier; color: #000000; display:absolute; padding-left:10px;
				padding-top:4px; padding-bottom:4px;
				">
				<pre>
---! note: 'timer' refers to a global time value, you can substitute it for t().
function drob(animtable)
	local self={}
	self.anid = &quot;init&quot; -- anim id/name
	self.anfr = 1 -- anim frame
	self.anti = timer -- anim tick
	self.antitr = 1/20 -- tick thresh
	self.animtable = animtable
	--[[
animtable
|	&gt;anid
|	|	&gt;anfr
|	|	|	&gt;sprinst
	]]--

-- -- --
	function self.update()
		if timer-self.anti&lt;self.antitr then return end
		self.anti=timer

		local cur=self.animtable[self.anid]

[ [size=16][color=#ffaabb] [ Continue Reading.. ] [/color][/size] ](/bbs/?pid=199923#p)</pre></div></td>
		 		<td background=/gfx/code_bg1.png width=16><div style="width:16px;display:block"></div></td>
		 		</tr></table></div></div></div>
			<div class=form_button style="float:left; margin-right:12px; margin-bottom:-10px" 
				onclick="toggle_set_button('rate_199923_like', 199923, 'like', 1);"
			>
				
	<div style="display:flex; align-items: center; cursor:pointer;"
		class="rate_199923_like"
		
	
			onclick="window.alert('Please log in first.')">
	<div 
		style="display:table; width:20px; height:20px"
		title="Give this post a star"
		class="i_rate_199923_like"
	>
			<img src="/gfx/set_like0.png" width=20 height=20>
		</div></div>
			</div>
		
			<div class=form_button style="float:left; margin-right:12px; margin-bottom:-10px" 
				onclick="toggle_set_button('rate_199923_fav', 199923, 'fav', 2);"
			>
				
	<div style="display:flex; align-items: center; cursor:pointer;"
		class="rate_199923_fav"
		
	
			onclick="window.alert('Please log in first.')">
	<div 
		style="display:table; width:20px; height:20px"
		title="Add to your favourites collection"
		class="i_rate_199923_fav"
	>
			<img src="/gfx/set_fav0.png" width=20 height=20>
		</div></div>
			</div>
		<a href="/bbs/?tid=160746#comments">
			<div class=form_button style="float:left; margin-right:12px; margin-bottom:-10px" >
				<img src="/gfx/i_discuss1.png" style="width:18px; height:16px; margin-right:8px; padding-top:2px; margin-bottom:-2px">
				0 comments
			</div>
		</a>
		</div></div></div></div></div><br><div style="width:100%; height:1px; background-color:#555; margin-bottom:10px"></div><div style="display:block; width:100%; max-width:100%;
			padding-bottom:0px;  margin-bottom:0px; margin-bottom:-16px; padding-bottom:0px "><div id=p style="padding:8px; display:block;"><div id=p199914 style="display:flex; 
		min-width:240px; margin-bottom:16px; 
		"><div class="desktop_div"
			style=" margin-right:16px; padding-top:6px; min-width:72px; padding-right:8px; ">
			<center><a href=/bbs/?uid=140026><img class=avatar width=64 height=64 src="/bimg/pi/pi26.png">
			<br>
		</a><div style="min-width:54px; max-width:66px; display:table"></div> 
			</center>
			</div><div style="width:100%;"><div style="display:flex; width:100%; justify-content: space-between;"><div><div style="font-size:32px; color:#ccc;"><a href="/bbs/?tid=160740">Squid Fight</a></div><div style="display:table;color:#49f;font-size:10pt">
	<a href="/bbs/?uid=140026"><b style="color:#fff;font-size:12pt">hyper_turbo</b></a>
	 &#8226; <a class="mobile_div" title="2026-11-25 17:54" href="/bbs/?pid=199914#p" style="color:#f8a">2026-11-25</a><a class="desktop_div" title="2026-11-25 17:54" href="/bbs/?pid=199914#p" style="color:#f8a">2026-11-25 17:54</a> &#8226; <div class=breadcrumbs style="display:inline; margin-left:0px; margin-top:4px"><div class=desktop_div><a href="/bbs">BBS</a>></div><a href="/bbs/?cat=7"> PICO-8</a>><a href="/bbs/?cat=7#sub=2"style="color:#fff">Cartridges</a></div></div></div><div style="max-width:64px; margin-left:4px"><div style="display:table; min-width:48px; min-height:48px">
		<div style=" margin:2px; background-color:#444;"><center>
				<div style="padding:8px; padding-left:8px; padding-right:8px;
					background-color:#444; display:table; cursor:pointer;
					"
				onClick="
					el1 = document.getElementById('set_extra_199914');
					if (toggle_visible(el1))
						install_dismisser(el1);
				">
					<img src="/gfx/top_drop.png" style="min-width:12px">
				</div> </center>  
		</div>
	
		</div>
	</div></div>
		<div id="set_extra_199914" style="display:none; float:right; width:288px; position:relative; top:34px; left:34px;
		"  >
		<div style=" padding:8px; background-color:#444;
			position:absolute; width:288px; 
			z-index: 300;
			box-shadow: -14px 14px 16px rgba(0.2, 0.0, 0.4, 0.1);
			"><div style="  margin:2px;">
			<div style="padding:4px; display:flex; background-color:#444;">
	<div style="display:flex; align-items: center; cursor:pointer;"
		class="rate_199914_watch"
		
	
			onclick="window.alert('Please log in first.')">
	<div 
		style="display:table; width:20px; height:20px"
		title=""
		class="i_rate_199914_watch"
	>
			<img src="/gfx/set_watch0.png" width=20 height=20>
		</div></div>
				<div style="margin-left:10px; cursor:pointer"
	onclick="toggle_set_button('rate_199914_watch', 199914, 'watch', 12);">Subscribe to this Thread<br><span style="color:#999;font-size:9pt">
			(Receive email notifications)</span></div>	</div>
		  </div><div style="  margin:2px;">
			<div style="padding:4px; display:flex; background-color:#444;">
	<div style="display:flex; align-items: center; cursor:pointer;"
		class="rate_199914_pinned"
		
	
			onclick="window.alert('Please log in first.')">
	<div 
		style="display:table; width:20px; height:20px"
		title=""
		class="i_rate_199914_pinned"
	>
			<img src="/gfx/set_pinned0.png" width=20 height=20>
		</div></div>
				<div style="margin-left:10px; cursor:pointer"
	onclick="toggle_set_button('rate_199914_pinned', 199914, 'pinned', 10);">Pin To Profile</div>	</div>
		  </div></div></div><br><div style="max-width:880px"><div style="min-height:44px;"><p><div style="display:table; margin:0px; padding:0px"><div id="psibebikusa-0" class="playarea_0" 
			style="width:100%;
			">
		<div id="cart_player_sibebikusa-0" style="overflow:hidden; display:; width:740px; 
			max-width:95vw; height:640px; max-height:95vw; background-color:#111">

			<div class="dormant_player" id="cart_player_dormant_sibebikusa-0" style="">

				<div style="position:absolute; z-index:20; padding:8px; max-width:740px;">
					<div style="font-size:15pt">
						<a  href="https://www.lexaloffle.com/bbs/?pid=sibebikusa#p">Squid Fight</a>
					</div>				
					<div style="font-size:11pt; margin-top:4px">
						by <a  href="https://www.lexaloffle.com/bbs/?uid=140026">hyper_turbo</a>
					</div>					
				</div>
				
	
				<center><div id="dormant_label_container" style="display:; position:relative; background-color:#000;
									width:640; height:640; max-width:95vw; max-height:95vw; align-items:center;">


					<div style="display:flex; position:absolute; z-index:10; width:100%; height:100%; align-items:center;">
						
						<img style="cursor:pointer; width:80px; height:80px; margin:auto;"
						onClick="activate_p8_player('/play/pico8_0207.js', 'sibebikusa-0', '/bbs/cposts/si/sibebikusa-0.p8.png', 'cart_player_sibebikusa-0', 'cart_player_dormant_sibebikusa-0');"
						src="/gfx/play80.png"/>
						
					</div>


					<img src="/bbs/thumbs/pico8_sibebikusa-0.png" style="opacity:0.7; width:100%; height:100%; ">

		
				</div></center>
			
			</div> <!-- dormant -->

		</div>
	<div style="display:table; width:100%; background-color:#222; padding-top:2px; padding-bottom:2px">
								<div class=desktop_div style="margin-top:4px;margin-left:8px;float:left;">
								<a href="/bbs/cposts/si/sibebikusa-0.p8.png"><img src="/gfx/cart32.png" width=16 height=20></a>
								</div>
								
								<div style="margin-top:6px;margin-left:4px;float:left;">
								<font color=#999 size=1>
								
								<a title="Open Cartridge File" href="/bbs/cposts/si/sibebikusa-0.p8.png">Cart</a> #sibebikusa-0

								| <span title="2026-11-25 17:46:40" >2026-11-25</span>

			 | 
	<a style="cursor:pointer;" 
	onclick='
 		
 		var el = document.getElementById("cartsrc_sibebikusa-0");
 		
 		if (el.style.display == "none")
		{
 			el.style.display = "";
			//print_cart_code("https://www.lexaloffle.com/bbs/cposts/si/sibebikusa-0.p8.png", "cartsrc_sibebikusa-0");
		}
 		else
 			el.style.display = "none";
 		
		/*
 		microAjax("/bbs/snippet.php?cart_id=sibebikusa-0&src=1",
				function (retdata){
					var el = document.getElementById("cartsrc_sibebikusa-0");
					el.innerHTML = retdata;
					
				}
			);
		*/
 	'>
 	Code &#9661;</a>
	<span  class=desktop_div >
	|
	<a style="cursor:pointer;" 
	onclick='
 		
 		var el = document.getElementById("cartembed_sibebikusa-0");
 		
 		if (el.style.display == "none")
 			el.style.display = "";
 		else
 			el.style.display = "none";
 	'>
 	Embed &#9661;</a>
 	</span> | <span class="desktop_div" style="color:#666">License:</span> <a target=_cc4 href="https://creativecommons.org/licenses/by-nc-sa/4.0/" style="color:#aaa">CC4-BY-NC-SA</a></div>
								
								<div class="desktop_div" style="float:right; margin-right:10px; margin-top:2px">
	<div style="display:flex; align-items: center; cursor:pointer;"
		class="rate_199914_fav"
		
	
			onclick="window.alert('Please log in first.')">
	<div 
		style="display:table; width:20px; height:20px"
		title="Add to your favourites collection"
		class="i_rate_199914_fav"
	>
			<img src="/gfx/set_fav0.png" width=20 height=20>
		</div></div></div>
								<div class="desktop_div" style="float:right; margin-right:10px; margin-top:2px">
	<div style="display:flex; align-items: center; cursor:pointer;"
		class="rate_199914_like"
		
	
			onclick="window.alert('Please log in first.')">
	<div 
		style="display:table; width:20px; height:20px"
		title="Give this post a star"
		class="i_rate_199914_like"
	>
			<img src="/gfx/set_like0.png" width=20 height=20>
		</div><div style="margin-left:4px; margin-right:6px; margin-top:2px; font-size:9pt; color:#999">4</div></div></div>
								
								</font></div></div></div>
 	<div style="max-width:740px; border:0px; margin:0px; padding:0px; background-color:#224; display:none" id="cartsrc_sibebikusa-0" >
	
		<iframe  loading="lazy" src="/bbs/snippet.php?cart_id=sibebikusa-0&src=1" style="width:100%; height:400px; border:none; overflow:hidden"></iframe>


	</div>
 	
	 	<div style="width:620px; display:none; background-color:#222;" id="cartembed_sibebikusa-0">
	
			<div style="padding:8px; display:table; color:#fff; width:100%">
				Copy and paste the snippet below into your HTML.
			</div> 
		
		
		<div style="padding:10px;">
		 	<textarea rows=5 class=lexinput  style="width:580px;height:50px;background-color:#fed;font-size:10pt;"><iframe src="https://www.lexaloffle.com/bbs/widget.php?pid=sibebikusa" allowfullscreen width="621" height="513" style="border:none; overflow:hidden"></iframe></textarea>
		</div>
		</div>
 	<br></p>
<p>You play as Oodon Beef, the love guardian of the penguin colony, BUT!!! A giant HATE filled squid has taken over the penguins bath house and filled all the inanimate objects with hate, fill them with love to defeat them!! can you defeat the giant squid and make the penguins bath house the sanctuary it once was? </p>
<p>x=fire</p>
<p>o=love missiles</p>
<p>Shoot enemies to increase your love and fill the missiles with love juice</p>
<p>launch the love missiles at enemies to completely over whelm them with love so they explode!</p>
<p>If a love missile hits, a multiplier upgrade is dropped!!</p>
<img loading="lazy" style="margin-bottom:16px" border=0 src="/media/140026/12_squidfight p8_2.png" alt="" />
<img loading="lazy" style="margin-bottom:16px" border=0 src="/media/140026/squidfight p8_8.png" alt="" /></div><div style="display:table; margin-bottom:8px; margin-top: 8px"><a href="/bbs/?cat=7#tag=shmup"><span class="tag">shmup</span></a> <a href="/bbs/?cat=7#tag=shooter"><span class="tag">shooter</span></a> <a href="/bbs/?cat=7#tag=penguin"><span class="tag">penguin</span></a> <a href="/bbs/?cat=7#tag=cute"><span class="tag">cute</span></a> <a href="/bbs/?cat=7#tag=bullet"><span class="tag">bullet</span></a> <a href="/bbs/?cat=7#tag=hell"><span class="tag">hell</span></a> <a href="/bbs/?cat=7#tag=arcade"><span class="tag">arcade</span></a> <a href="/bbs/?cat=7#tag=score"><span class="tag">score</span></a> </div>
			<div class=form_button style="float:left; margin-right:12px; margin-bottom:-10px" 
				onclick="toggle_set_button('rate_199914_like', 199914, 'like', 1);"
			>
				
	<div style="display:flex; align-items: center; cursor:pointer;"
		class="rate_199914_like"
		
	
			onclick="window.alert('Please log in first.')">
	<div 
		style="display:table; width:20px; height:20px"
		title="Give this post a star"
		class="i_rate_199914_like"
	>
			<img src="/gfx/set_like0.png" width=20 height=20>
		</div><div style="margin-left:4px; margin-right:6px; margin-top:2px; font-size:9pt; color:#999">4</div></div>
			</div>
		
			<div class=form_button style="float:left; margin-right:12px; margin-bottom:-10px" 
				onclick="toggle_set_button('rate_199914_fav', 199914, 'fav', 2);"
			>
				
	<div style="display:flex; align-items: center; cursor:pointer;"
		class="rate_199914_fav"
		
	
			onclick="window.alert('Please log in first.')">
	<div 
		style="display:table; width:20px; height:20px"
		title="Add to your favourites collection"
		class="i_rate_199914_fav"
	>
			<img src="/gfx/set_fav0.png" width=20 height=20>
		</div></div>
			</div>
		<a href="/bbs/?tid=160740#comments">
			<div class=form_button style="float:left; margin-right:12px; margin-bottom:-10px" >
				<img src="/gfx/i_discuss1.png" style="width:18px; height:16px; margin-right:8px; padding-top:2px; margin-bottom:-2px">
				2 comments
			</div>
		</a>
		<a href="/bbs/?uid=140202" title="canemxiao" style="height:40px">
						<img loading="lazy"  src="/bimg/pi/pi10.png" class=avatar_tiny style="float:left; width:32px; height:32px; margin-right:4px; margin-top:14px;"></a><a href="/bbs/?uid=140026" title="hyper_turbo" style="height:40px">
						<img loading="lazy"  src="/bimg/pi/pi26.png" class=avatar_tiny style="float:left; width:32px; height:32px; margin-right:4px; margin-top:14px;"></a></div></div></div></div></div><br><div style="width:100%; height:1px; background-color:#555; margin-bottom:10px"></div><div style="display:block; width:100%; max-width:100%;
			padding-bottom:0px;  margin-bottom:0px; margin-bottom:-16px; padding-bottom:0px "><div id=p style="padding:8px; display:block;"><div id=p199913 style="display:flex; 
		min-width:240px; margin-bottom:16px; 
		"><div class="desktop_div"
			style=" margin-right:16px; padding-top:6px; min-width:72px; padding-right:8px; ">
			<center><a href=/bbs/?uid=135053><img class=avatar width=64 height=64 src="winterfell">
			<br>
		</a><div style="min-width:54px; max-width:66px; display:table"></div> 
			</center>
			</div><div style="width:100%;"><div style="display:flex; width:100%; justify-content: space-between;"><div><div style="font-size:32px; color:#ccc;"><a href="/bbs/?tid=160739">cat game</a></div><div style="display:table;color:#49f;font-size:10pt">
	<a href="/bbs/?uid=135053"><b style="color:#fff;font-size:12pt">winterfell</b></a>
	 &#8226; <a class="mobile_div" title="2026-11-25 17:29   *edited 2026-11-25 17:30" href="/bbs/?pid=199913#p" style="color:#f8a">2026-11-25*</a><a class="desktop_div" title="2026-11-25 17:29   *edited 2026-11-25 17:30" href="/bbs/?pid=199913#p" style="color:#f8a">2026-11-25 17:29*</a> &#8226; <div class=breadcrumbs style="display:inline; margin-left:0px; margin-top:4px"><div class=desktop_div><a href="/bbs">BBS</a>></div><a href="/bbs/?cat=7"> PICO-8</a>><a href="/bbs/?cat=7#sub=2"style="color:#fff">Cartridges</a></div></div></div><div style="max-width:64px; margin-left:4px"><div style="display:table; min-width:48px; min-height:48px">
		<div style=" margin:2px; background-color:#444;"><center>
				<div style="padding:8px; padding-left:8px; padding-right:8px;
					background-color:#444; display:table; cursor:pointer;
					"
				onClick="
					el1 = document.getElementById('set_extra_199913');
					if (toggle_visible(el1))
						install_dismisser(el1);
				">
					<img src="/gfx/top_drop.png" style="min-width:12px">
				</div> </center>  
		</div>
	
		</div>
	</div></div>
		<div id="set_extra_199913" style="display:none; float:right; width:288px; position:relative; top:34px; left:34px;
		"  >
		<div style=" padding:8px; background-color:#444;
			position:absolute; width:288px; 
			z-index: 300;
			box-shadow: -14px 14px 16px rgba(0.2, 0.0, 0.4, 0.1);
			"><div style="  margin:2px;">
			<div style="padding:4px; display:flex; background-color:#444;">
	<div style="display:flex; align-items: center; cursor:pointer;"
		class="rate_199913_watch"
		
	
			onclick="window.alert('Please log in first.')">
	<div 
		style="display:table; width:20px; height:20px"
		title=""
		class="i_rate_199913_watch"
	>
			<img src="/gfx/set_watch0.png" width=20 height=20>
		</div></div>
				<div style="margin-left:10px; cursor:pointer"
	onclick="toggle_set_button('rate_199913_watch', 199913, 'watch', 12);">Subscribe to this Thread<br><span style="color:#999;font-size:9pt">
			(Receive email notifications)</span></div>	</div>
		  </div><div style="  margin:2px;">
			<div style="padding:4px; display:flex; background-color:#444;">
	<div style="display:flex; align-items: center; cursor:pointer;"
		class="rate_199913_pinned"
		
	
			onclick="window.alert('Please log in first.')">
	<div 
		style="display:table; width:20px; height:20px"
		title=""
		class="i_rate_199913_pinned"
	>
			<img src="/gfx/set_pinned0.png" width=20 height=20>
		</div></div>
				<div style="margin-left:10px; cursor:pointer"
	onclick="toggle_set_button('rate_199913_pinned', 199913, 'pinned', 10);">Pin To Profile</div>	</div>
		  </div></div></div><br><div style="max-width:880px"><div style="min-height:44px;"><p><div style="display:table; margin:0px; padding:0px"><div id="ptogiparane-0" class="playarea_0" 
			style="width:100%;
			">
		<div id="cart_player_togiparane-0" style="overflow:hidden; display:; width:740px; 
			max-width:95vw; height:640px; max-height:95vw; background-color:#111">

			<div class="dormant_player" id="cart_player_dormant_togiparane-0" style="">

				<div style="position:absolute; z-index:20; padding:8px; max-width:740px;">
					<div style="font-size:15pt">
						<a  href="https://www.lexaloffle.com/bbs/?pid=togiparane#p">Cat game for lumeow game jam</a>
					</div>				
					<div style="font-size:11pt; margin-top:4px">
						by <a  href="https://www.lexaloffle.com/bbs/?uid=135053">winterfell</a>
					</div>					
				</div>
				
	
				<center><div id="dormant_label_container" style="display:; position:relative; background-color:#000;
									width:640; height:640; max-width:95vw; max-height:95vw; align-items:center;">


					<div style="display:flex; position:absolute; z-index:10; width:100%; height:100%; align-items:center;">
						
						<img style="cursor:pointer; width:80px; height:80px; margin:auto;"
						onClick="activate_p8_player('/play/pico8_0207.js', 'togiparane-0', '/bbs/cposts/to/togiparane-0.p8.png', 'cart_player_togiparane-0', 'cart_player_dormant_togiparane-0');"
						src="/gfx/play80.png"/>
						
					</div>


					<img src="/bbs/thumbs/pico8_togiparane-0.png" style="opacity:0.7; width:100%; height:100%; ">

		
				</div></center>
			
			</div> <!-- dormant -->

		</div>
	<div style="display:table; width:100%; background-color:#222; padding-top:2px; padding-bottom:2px">
								<div class=desktop_div style="margin-top:4px;margin-left:8px;float:left;">
								<a href="/bbs/cposts/to/togiparane-0.p8.png"><img src="/gfx/cart32.png" width=16 height=20></a>
								</div>
								
								<div style="margin-top:6px;margin-left:4px;float:left;">
								<font color=#999 size=1>
								
								<a title="Open Cartridge File" href="/bbs/cposts/to/togiparane-0.p8.png">Cart</a> #togiparane-0

								| <span title="2026-11-25 17:29:34" >2026-11-25</span>

			 | 
	<a style="cursor:pointer;" 
	onclick='
 		
 		var el = document.getElementById("cartsrc_togiparane-0");
 		
 		if (el.style.display == "none")
		{
 			el.style.display = "";
			//print_cart_code("https://www.lexaloffle.com/bbs/cposts/to/togiparane-0.p8.png", "cartsrc_togiparane-0");
		}
 		else
 			el.style.display = "none";
 		
		/*
 		microAjax("/bbs/snippet.php?cart_id=togiparane-0&src=1",
				function (retdata){
					var el = document.getElementById("cartsrc_togiparane-0");
					el.innerHTML = retdata;
					
				}
			);
		*/
 	'>
 	Code &#9661;</a>
	<span  class=desktop_div >
	|
	<a style="cursor:pointer;" 
	onclick='
 		
 		var el = document.getElementById("cartembed_togiparane-0");
 		
 		if (el.style.display == "none")
 			el.style.display = "";
 		else
 			el.style.display = "none";
 	'>
 	Embed &#9661;</a>
 	</span> | <span class="desktop_div" style="color:#666">License:</span> <a target=_cc4 href="https://creativecommons.org/licenses/by-nc-sa/4.0/" style="color:#aaa">CC4-BY-NC-SA</a></div>
								
								<div class="desktop_div" style="float:right; margin-right:10px; margin-top:2px">
	<div style="display:flex; align-items: center; cursor:pointer;"
		class="rate_199913_fav"
		
	
			onclick="window.alert('Please log in first.')">
	<div 
		style="display:table; width:20px; height:20px"
		title="Add to your favourites collection"
		class="i_rate_199913_fav"
	>
			<img src="/gfx/set_fav0.png" width=20 height=20>
		</div></div></div>
								<div class="desktop_div" style="float:right; margin-right:10px; margin-top:2px">
	<div style="display:flex; align-items: center; cursor:pointer;"
		class="rate_199913_like"
		
	
			onclick="window.alert('Please log in first.')">
	<div 
		style="display:table; width:20px; height:20px"
		title="Give this post a star"
		class="i_rate_199913_like"
	>
			<img src="/gfx/set_like0.png" width=20 height=20>
		</div><div style="margin-left:4px; margin-right:6px; margin-top:2px; font-size:9pt; color:#999">1</div></div></div>
								
								</font></div></div></div>
 	<div style="max-width:740px; border:0px; margin:0px; padding:0px; background-color:#224; display:none" id="cartsrc_togiparane-0" >
	
		<iframe  loading="lazy" src="/bbs/snippet.php?cart_id=togiparane-0&src=1" style="width:100%; height:400px; border:none; overflow:hidden"></iframe>


	</div>
 	
	 	<div style="width:620px; display:none; background-color:#222;" id="cartembed_togiparane-0">
	
			<div style="padding:8px; display:table; color:#fff; width:100%">
				Copy and paste the snippet below into your HTML.
			</div> 
		
		
		<div style="padding:10px;">
		 	<textarea rows=5 class=lexinput  style="width:580px;height:50px;background-color:#fed;font-size:10pt;"><iframe src="https://www.lexaloffle.com/bbs/widget.php?pid=togiparane" allowfullscreen width="621" height="513" style="border:none; overflow:hidden"></iframe></textarea>
		</div>
		</div>
 	<br></p></div>
			<div class=form_button style="float:left; margin-right:12px; margin-bottom:-10px" 
				onclick="toggle_set_button('rate_199913_like', 199913, 'like', 1);"
			>
				
	<div style="display:flex; align-items: center; cursor:pointer;"
		class="rate_199913_like"
		
	
			onclick="window.alert('Please log in first.')">
	<div 
		style="display:table; width:20px; height:20px"
		title="Give this post a star"
		class="i_rate_199913_like"
	>
			<img src="/gfx/set_like0.png" width=20 height=20>
		</div><div style="margin-left:4px; margin-right:6px; margin-top:2px; font-size:9pt; color:#999">1</div></div>
			</div>
		
			<div class=form_button style="float:left; margin-right:12px; margin-bottom:-10px" 
				onclick="toggle_set_button('rate_199913_fav', 199913, 'fav', 2);"
			>
				
	<div style="display:flex; align-items: center; cursor:pointer;"
		class="rate_199913_fav"
		
	
			onclick="window.alert('Please log in first.')">
	<div 
		style="display:table; width:20px; height:20px"
		title="Add to your favourites collection"
		class="i_rate_199913_fav"
	>
			<img src="/gfx/set_fav0.png" width=20 height=20>
		</div></div>
			</div>
		<a href="/bbs/?tid=160739#comments">
			<div class=form_button style="float:left; margin-right:12px; margin-bottom:-10px" >
				<img src="/gfx/i_discuss1.png" style="width:18px; height:16px; margin-right:8px; padding-top:2px; margin-bottom:-2px">
				0 comments
			</div>
		</a>
		</div></div></div></div></div><br><div style="width:100%; height:1px; background-color:#555; margin-bottom:10px"></div><div style="display:block; width:100%; max-width:100%;
			padding-bottom:0px;  margin-bottom:0px; margin-bottom:-16px; padding-bottom:0px "><div id=p style="padding:8px; display:block;"><div id=p199900 style="display:flex; 
		min-width:240px; margin-bottom:16px; 
		"><div class="desktop_div"
			style=" margin-right:16px; padding-top:6px; min-width:72px; padding-right:8px; ">
			<center><a href=/bbs/?uid=155786><img class=avatar width=64 height=64 src="/bimg/pi/pi10.png">
			<br>
		</a><div style="min-width:54px; max-width:66px; display:table"></div> 
			</center>
			</div><div style="width:100%;"><div style="display:flex; width:100%; justify-content: space-between;"><div><div style="font-size:32px; color:#ccc;"><a href="/bbs/?tid=160733">Haunted Kitchen</a></div><div style="display:table;color:#49f;font-size:10pt">
	<a href="/bbs/?uid=155786"><b style="color:#fff;font-size:12pt">fonsecads</b></a>
	 &#8226; <a class="mobile_div" title="2026-11-25 14:41   *edited 2026-11-25 15:10" href="/bbs/?pid=199900#p" style="color:#f8a">2026-11-25*</a><a class="desktop_div" title="2026-11-25 14:41   *edited 2026-11-25 15:10" href="/bbs/?pid=199900#p" style="color:#f8a">2026-11-25 14:41*</a> &#8226; <div class=breadcrumbs style="display:inline; margin-left:0px; margin-top:4px"><div class=desktop_div><a href="/bbs">BBS</a>></div><a href="/bbs/?cat=7"> PICO-8</a>><a href="/bbs/?cat=7#sub=2"style="color:#fff">Cartridges</a></div></div></div><div style="max-width:64px; margin-left:4px"><div style="display:table; min-width:48px; min-height:48px">
		<div style=" margin:2px; background-color:#444;"><center>
				<div style="padding:8px; padding-left:8px; padding-right:8px;
					background-color:#444; display:table; cursor:pointer;
					"
				onClick="
					el1 = document.getElementById('set_extra_199900');
					if (toggle_visible(el1))
						install_dismisser(el1);
				">
					<img src="/gfx/top_drop.png" style="min-width:12px">
				</div> </center>  
		</div>
	
		</div>
	</div></div>
		<div id="set_extra_199900" style="display:none; float:right; width:288px; position:relative; top:34px; left:34px;
		"  >
		<div style=" padding:8px; background-color:#444;
			position:absolute; width:288px; 
			z-index: 300;
			box-shadow: -14px 14px 16px rgba(0.2, 0.0, 0.4, 0.1);
			"><div style="  margin:2px;">
			<div style="padding:4px; display:flex; background-color:#444;">
	<div style="display:flex; align-items: center; cursor:pointer;"
		class="rate_199900_watch"
		
	
			onclick="window.alert('Please log in first.')">
	<div 
		style="display:table; width:20px; height:20px"
		title=""
		class="i_rate_199900_watch"
	>
			<img src="/gfx/set_watch0.png" width=20 height=20>
		</div></div>
				<div style="margin-left:10px; cursor:pointer"
	onclick="toggle_set_button('rate_199900_watch', 199900, 'watch', 12);">Subscribe to this Thread<br><span style="color:#999;font-size:9pt">
			(Receive email notifications)</span></div>	</div>
		  </div><div style="  margin:2px;">
			<div style="padding:4px; display:flex; background-color:#444;">
	<div style="display:flex; align-items: center; cursor:pointer;"
		class="rate_199900_pinned"
		
	
			onclick="window.alert('Please log in first.')">
	<div 
		style="display:table; width:20px; height:20px"
		title=""
		class="i_rate_199900_pinned"
	>
			<img src="/gfx/set_pinned0.png" width=20 height=20>
		</div></div>
				<div style="margin-left:10px; cursor:pointer"
	onclick="toggle_set_button('rate_199900_pinned', 199900, 'pinned', 10);">Pin To Profile</div>	</div>
		  </div></div></div><br><div style="max-width:880px"><div style="min-height:44px;"><p><div style="display:table; margin:0px; padding:0px"><div id="phauntedkitchen-1" class="playarea_0" 
			style="width:100%;
			">
		<div id="cart_player_hauntedkitchen-1" style="overflow:hidden; display:; width:740px; 
			max-width:95vw; height:640px; max-height:95vw; background-color:#111">

			<div class="dormant_player" id="cart_player_dormant_hauntedkitchen-1" style="">

				<div style="position:absolute; z-index:20; padding:8px; max-width:740px;">
					<div style="font-size:15pt">
						<a  href="https://www.lexaloffle.com/bbs/?pid=hauntedkitchen#p">Haunted Kitchen 1.6</a>
					</div>				
					<div style="font-size:11pt; margin-top:4px">
						by <a  href="https://www.lexaloffle.com/bbs/?uid=155786">fonsecads</a>
					</div>					
				</div>
				
	
				<center><div id="dormant_label_container" style="display:; position:relative; background-color:#000;
									width:640; height:640; max-width:95vw; max-height:95vw; align-items:center;">


					<div style="display:flex; position:absolute; z-index:10; width:100%; height:100%; align-items:center;">
						
						<img style="cursor:pointer; width:80px; height:80px; margin:auto;"
						onClick="activate_p8_player('/play/pico8_0207.js', 'hauntedkitchen-1', '/bbs/cposts/ha/hauntedkitchen-1.p8.png', 'cart_player_hauntedkitchen-1', 'cart_player_dormant_hauntedkitchen-1');"
						src="/gfx/play80.png"/>
						
					</div>


					<img src="/bbs/thumbs/pico8_hauntedkitchen-1.png" style="opacity:0.7; width:100%; height:100%; ">

		
				</div></center>
			
			</div> <!-- dormant -->

		</div>
	<div style="display:table; width:100%; background-color:#222; padding-top:2px; padding-bottom:2px">
								<div class=desktop_div style="margin-top:4px;margin-left:8px;float:left;">
								<a href="/bbs/cposts/ha/hauntedkitchen-1.p8.png"><img src="/gfx/cart32.png" width=16 height=20></a>
								</div>
								
								<div style="margin-top:6px;margin-left:4px;float:left;">
								<font color=#999 size=1>
								
								<a title="Open Cartridge File" href="/bbs/cposts/ha/hauntedkitchen-1.p8.png">Cart</a> #hauntedkitchen-1

								| <span title="2026-11-25 14:37:43" >2026-11-25</span>

			 | 
	<a style="cursor:pointer;" 
	onclick='
 		
 		var el = document.getElementById("cartsrc_hauntedkitchen-1");
 		
 		if (el.style.display == "none")
		{
 			el.style.display = "";
			//print_cart_code("https://www.lexaloffle.com/bbs/cposts/ha/hauntedkitchen-1.p8.png", "cartsrc_hauntedkitchen-1");
		}
 		else
 			el.style.display = "none";
 		
		/*
 		microAjax("/bbs/snippet.php?cart_id=hauntedkitchen-1&src=1",
				function (retdata){
					var el = document.getElementById("cartsrc_hauntedkitchen-1");
					el.innerHTML = retdata;
					
				}
			);
		*/
 	'>
 	Code &#9661;</a>
	<span  class=desktop_div >
	|
	<a style="cursor:pointer;" 
	onclick='
 		
 		var el = document.getElementById("cartembed_hauntedkitchen-1");
 		
 		if (el.style.display == "none")
 			el.style.display = "";
 		else
 			el.style.display = "none";
 	'>
 	Embed &#9661;</a>
 	</span> | <span style="color:#777">No License</a> </div>
								
								<div class="desktop_div" style="float:right; margin-right:10px; margin-top:2px">
	<div style="display:flex; align-items: center; cursor:pointer;"
		class="rate_199900_fav"
		
	
			onclick="window.alert('Please log in first.')">
	<div 
		style="display:table; width:20px; height:20px"
		title="Add to your favourites collection"
		class="i_rate_199900_fav"
	>
			<img src="/gfx/set_fav0.png" width=20 height=20>
		</div></div></div>
								<div class="desktop_div" style="float:right; margin-right:10px; margin-top:2px">
	<div style="display:flex; align-items: center; cursor:pointer;"
		class="rate_199900_like"
		
	
			onclick="window.alert('Please log in first.')">
	<div 
		style="display:table; width:20px; height:20px"
		title="Give this post a star"
		class="i_rate_199900_like"
	>
			<img src="/gfx/set_like0.png" width=20 height=20>
		</div><div style="margin-left:4px; margin-right:6px; margin-top:2px; font-size:9pt; color:#999">6</div></div></div>
								
								</font></div></div></div>
 	<div style="max-width:740px; border:0px; margin:0px; padding:0px; background-color:#224; display:none" id="cartsrc_hauntedkitchen-1" >
	
		<iframe  loading="lazy" src="/bbs/snippet.php?cart_id=hauntedkitchen-1&src=1" style="width:100%; height:400px; border:none; overflow:hidden"></iframe>


	</div>
 	
	 	<div style="width:620px; display:none; background-color:#222;" id="cartembed_hauntedkitchen-1">
	
			<div style="padding:8px; display:table; color:#fff; width:100%">
				Copy and paste the snippet below into your HTML.
			</div> 
		
				<div style="padding:8px; display:table; color:#fab;">
					Note: This cartridge's settings do not allow embedded playback. A [Play at lexaloffle] link will be included instead.
				</div>
			
		
		<div style="padding:10px;">
		 	<textarea rows=5 class=lexinput  style="width:580px;height:50px;background-color:#fed;font-size:10pt;"><iframe src="https://www.lexaloffle.com/bbs/widget.php?pid=hauntedkitchen" allowfullscreen width="621" height="513" style="border:none; overflow:hidden"></iframe></textarea>
		</div>
		</div>
 	<br></p>
<h1>The kitchen is open. The monsters are hungry. And Halloween night waits for no one.</h1>
<p>When Nico agreed to work at an old mansion on Halloween night, he thought he would find a dusty kitchen and, if he was lucky, a few cobwebs. Instead, he found a dining hall packed with unusual guests: ghosts, vampires, and mummies, all waiting for the house&rsquo;s most famous dish, a steaming bowl of pumpkin soup.</p>
<p>They say the mansion has served banquets to creatures of the night for generations. But after so many years with its doors closed, the tradition was nearly forgotten. Now it is up to Nico to light the cauldron, restore the kitchen&rsquo;s reputation, and prove that even the pickiest monsters can be won over by a good meal.</p>
<p><a href="/bbs/?pid=199900#p"> <span style="font-size: 16px;"><span style="color: #ffaabb;"> [ Continue Reading.. ] </span></span> </a></p></div>
			<div class=form_button style="float:left; margin-right:12px; margin-bottom:-10px" 
				onclick="toggle_set_button('rate_199900_like', 199900, 'like', 1);"
			>
				
	<div style="display:flex; align-items: center; cursor:pointer;"
		class="rate_199900_like"
		
	
			onclick="window.alert('Please log in first.')">
	<div 
		style="display:table; width:20px; height:20px"
		title="Give this post a star"
		class="i_rate_199900_like"
	>
			<img src="/gfx/set_like0.png" width=20 height=20>
		</div><div style="margin-left:4px; margin-right:6px; margin-top:2px; font-size:9pt; color:#999">6</div></div>
			</div>
		
			<div class=form_button style="float:left; margin-right:12px; margin-bottom:-10px" 
				onclick="toggle_set_button('rate_199900_fav', 199900, 'fav', 2);"
			>
				
	<div style="display:flex; align-items: center; cursor:pointer;"
		class="rate_199900_fav"
		
	
			onclick="window.alert('Please log in first.')">
	<div 
		style="display:table; width:20px; height:20px"
		title="Add to your favourites collection"
		class="i_rate_199900_fav"
	>
			<img src="/gfx/set_fav0.png" width=20 height=20>
		</div></div>
			</div>
		<a href="/bbs/?tid=160733#comments">
			<div class=form_button style="float:left; margin-right:12px; margin-bottom:-10px" >
				<img src="/gfx/i_discuss1.png" style="width:18px; height:16px; margin-right:8px; padding-top:2px; margin-bottom:-2px">
				1 comment
			</div>
		</a>
		<a href="/bbs/?uid=78803" title="mabbees" style="height:40px">
						<img loading="lazy"  src="/media/78803/pico-8-avatar.webp" class=avatar_tiny style="float:left; width:32px; height:32px; margin-right:4px; margin-top:14px;"></a></div></div></div></div></div><br><br><hr>
				<br><center><div style="width:320px; display:flex">
					<a href="?cat=7&following=0" class=form_button >Top</a>
					&nbsp&nbsp
					<a href="?cat=7&following=0&beforewhen=2026-11-25 14:41:40" class=form_button >Load More Posts -></a>
				</div></center><br></div></div>
			

	<div id="lex_footer"
		style="
		width:100%;
		min-height:300px;
		background-color:#111;
	"><div style="padding:20px">
	
	<center><div style="display:table">
	
		<div style="display:block; margin-bottom:10px;">
		<center>
			<a style="margin:8px" href="/info.php">About</a> |
			<a style="margin:8px" href="/cdn-cgi/l/email-protection#d6beb3af96bab3aeb7bab9b0b0bab3f8b5b9bb">Contact</a> |
			<a style="margin:8px"  href="/games.php?page=updates">Updates</a> |
			<a style="margin:8px"  href="/info.php?page=tos">Terms of Use</a>
		</center>
		</div>
		
		<center>
			<div style="display:table; margin-bottom:10px">
			<div style="font-size:10pt; display:flex; align-items:center">
				Follow Lexaloffle:
				&nbsp
				<a href="https://mastodon.social/@zep" class=social_button><img class=pixel_perfect src="/gfx/so_mastodon.png" width=32 height=32 border=0></a>
				&nbsp
				<a href="https://bsky.app/profile/lexaloffle.bsky.social" class=social_button><img class=pixel_perfect src="/gfx/so_bluesky.png" width=32 height=32 border=0></a>
				&nbsp
				<a href="https://www.youtube.com/user/lexaloffletv" class=social_button>
					<img class=pixel_perfect  src="/gfx/so_youtube.png" width=32 height=32 border=0></a>			
				&nbsp
				<a href="https://www.lexaloffle.com/bbs/feed.php" class=social_button><img class=pixel_perfect  src="/gfx/so_rss.png" width=32 height=32></a>
			</div>
			</div>
			
			<div style="color:#777;font-size:8pt;">
			
				Generated 2026-11-30 04:36:16 |
				0.148s | 
				Q:130 <div id=cache_info style="display:inline;"> </div>
			</div>

		</center>

	</div></center>
	

	</div></div>


</div>
<script data-cfasync="false" src="/cdn-cgi/scripts/5c5dd728/cloudflare-static/email-decode.min.js"></script><script type="module" src="https://static.cloudflareinsights.com/beacon.min.js/vce701823e78c4301a35b7e07294d87301792088814092" integrity="sha512-UKNk8GbxkABxKcXYuLkO16EleLGUkcvJWtpSNmExE0Too3ZaFAxTscNWEc1OdAv5/BikHawapSCaiD2XCmp+Bw==" data-cf-beacon='{"version":"2024.11.0","token":"3e8e9951ea3347218ec578605c0d9004","spa":2}' crossorigin="anonymous"></script>
</body>
</html>
	


