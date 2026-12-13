(function(){
if(localStorage.getItem('aco-cookie-consent'))return;
var s=document.createElement('style');
s.textContent=[
'.cc-banner{position:fixed;bottom:calc(100px + env(safe-area-inset-bottom,0px));left:50%;transform:translateX(-50%);z-index:9999;display:flex;align-items:center;gap:14px;',
'padding:14px 18px;border-radius:20px;background:rgba(12,22,36,.72);backdrop-filter:blur(22px) saturate(150%);-webkit-backdrop-filter:blur(22px) saturate(150%);',
'border:1px solid rgba(255,255,255,.16);box-shadow:inset 0 1px 0 rgba(255,255,255,.12),0 12px 36px -8px rgba(2,10,24,.65);',
'max-width:640px;width:calc(100% - 32px);font-size:13px;color:rgba(255,255,255,.85);font-family:inherit}',
'.cc-banner a{color:#f5d68a;text-decoration:underline;text-underline-offset:2px}',
'.cc-text{flex:1;line-height:1.55;min-width:0}',
'.cc-actions{display:flex;align-items:center;gap:8px;flex:none}',
'.cc-btn{border:0;border-radius:999px;padding:10px 18px;font-size:12.5px;font-weight:700;cursor:pointer;white-space:nowrap;font-family:inherit;transition:filter .18s,transform .18s,background .18s}',
'.cc-btn:active{transform:scale(.97)}',
'.cc-accept{background:#f5d68a;color:#17222e;box-shadow:0 2px 8px rgba(2,10,24,.4)}',
'.cc-accept:hover{filter:brightness(1.06)}',
'.cc-essential{background:rgba(255,255,255,.06);color:rgba(255,255,255,.78);border:1px solid rgba(255,255,255,.22)}',
'.cc-essential:hover{background:rgba(255,255,255,.12);color:#fff}',
'@media(max-width:560px){.cc-banner{flex-direction:column;align-items:stretch;gap:12px;padding:16px;border-radius:24px}.cc-actions{display:flex;gap:8px}.cc-btn{flex:1;min-height:44px;text-align:center}}'
].join('');
document.head.appendChild(s);
var b=document.createElement('div');b.className='cc-banner';
b.setAttribute('role','dialog');b.setAttribute('aria-label','Cookie consent');
b.innerHTML='<span class="cc-text">We use cookies to improve your experience and analyse traffic. See our <a href="/privacy.php">Privacy Policy</a>.</span>'
+'<span class="cc-actions"><button type="button" class="cc-btn cc-essential">Essential only</button>'
+'<button type="button" class="cc-btn cc-accept">Accept</button></span>';
document.body.appendChild(b);
function fireConsent(level){
try{document.dispatchEvent(new CustomEvent('aco:cookie-consent:'+level));}catch(e){}
}
b.querySelector('.cc-accept').onclick=function(){localStorage.setItem('aco-cookie-consent','all');b.remove();fireConsent('all');};
b.querySelector('.cc-essential').onclick=function(){localStorage.setItem('aco-cookie-consent','essential');b.remove();fireConsent('essential');};
})();
