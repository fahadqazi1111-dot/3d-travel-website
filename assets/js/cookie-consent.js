(function(){
if(localStorage.getItem('aco-cookie-consent'))return;
var s=document.createElement('style');
s.textContent='.cc-banner{position:fixed;bottom:16px;left:50%;transform:translateX(-50%);z-index:9999;display:flex;align-items:center;gap:12px;padding:12px 18px;border-radius:14px;background:rgba(10,15,26,.92);backdrop-filter:blur(12px);border:1px solid rgba(255,255,255,.12);box-shadow:0 8px 32px rgba(0,0,0,.4);max-width:680px;width:calc(100% - 32px);font-size:13px;color:rgba(255,255,255,.85);font-family:inherit}.cc-banner a{color:#f0a45c;text-decoration:underline}.cc-btn{border:0;border-radius:8px;padding:7px 16px;font-size:12px;font-weight:700;cursor:pointer;white-space:nowrap}.cc-accept{background:#22c55e;color:#fff}.cc-essential{background:transparent;color:rgba(255,255,255,.6);border:1px solid rgba(255,255,255,.2)}.cc-text{flex:1;line-height:1.5}@media(max-width:560px){.cc-banner{flex-direction:column;align-items:stretch;gap:10px}.cc-btn{width:100%;text-align:center}}';
document.head.appendChild(s);
var b=document.createElement('div');b.className='cc-banner';
b.innerHTML='<span class="cc-text">We use cookies to improve your experience and analyse traffic. See our <a href="/privacy.php">Privacy Policy</a>.</span><button class="cc-essential">Essential only</button><button class="cc-accept">Accept</button>';
document.body.appendChild(b);
function fireConsent(level){
try{document.dispatchEvent(new CustomEvent('aco:cookie-consent:'+level));}catch(e){}
}
b.querySelector('.cc-accept').onclick=function(){localStorage.setItem('aco-cookie-consent','all');b.remove();fireConsent('all');};
b.querySelector('.cc-essential').onclick=function(){localStorage.setItem('aco-cookie-consent','essential');b.remove();fireConsent('essential');};
})();
