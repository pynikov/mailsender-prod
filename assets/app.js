'use strict';
let running=false,timer=null,busy=false,statusBusy=false,ajaxInterval=UI_CONFIG.ajax_interval_ms||1200,lastStatus=null;
const qs=s=>document.querySelector(s);

let nextStepAt=0,waitUntil=0,runStartedAt=0,elapsedMs=0,runStartCount=0,lastSyncAt=0,pendingAction='',waitingReason='';
function duration(seconds){seconds=Math.max(0,Math.ceil(seconds));const h=Math.floor(seconds/3600),m=Math.floor(seconds%3600/60),s=seconds%60;return (h?String(h).padStart(2,'0')+':':'')+String(m).padStart(2,'0')+':'+String(s).padStart(2,'0');}
function currentCount(){if(!lastStatus)return 0;return Number(lastStatus.simulation?lastStatus.state.simulated_total:lastStatus.state.total_sent)||0;}
function beginRun(){elapsedMs=0;runStartedAt=Date.now();runStartCount=currentCount();waitUntil=0;waitingReason='';}
function finishRun(){if(runStartedAt){elapsedMs+=Date.now()-runStartedAt;runStartedAt=0;}nextStepAt=0;waitUntil=0;}
function paintActivity(){
 if(UI_CONFIG.read_only){qs('#runElapsed').textContent='—';qs('#nextStep').textContent='Только просмотр';qs('#runRate').textContent='—';qs('#waitCaption').hidden=true;return;}
 const elapsed=elapsedMs+(runStartedAt?Date.now()-runStartedAt:0);qs('#runElapsed').textContent=duration(Math.floor(elapsed/1000));
 qs('#nextStep').textContent=busy&&pendingAction==='step'?'Обработка…':running&&nextStepAt?'Через '+duration((nextStepAt-Date.now())/1000):(lastStatus?.processed_pct===100?'Завершено':(elapsed>0?'На паузе':'Ожидает запуска'));
 const delta=Math.max(0,currentCount()-runStartCount);qs('#runRate').textContent=elapsed>0?new Intl.NumberFormat('ru-RU').format(delta)+' · '+(delta>0&&elapsed>=1000?new Intl.NumberFormat('ru-RU',{maximumFractionDigits:1}).format(delta/(elapsed/60000))+' / мин':'—'):'—';
 const wait=qs('#waitCaption');wait.hidden=!(running&&waitUntil>Date.now());if(!wait.hidden)wait.textContent=waitingReason+'. Ожидание: '+duration((waitUntil-Date.now())/1000)+'.';
}
function paintControls(){
 if(UI_CONFIG.read_only)return;
 for(const b of document.querySelectorAll('[onclick="startSending()"]')){b.disabled=running||busy||!!lastStatus?.state.inflight||lastStatus?.queue_bytes===0;b.classList.toggle('is-busy',pendingAction==='start');b.setAttribute('aria-busy',pendingAction==='start'?'true':'false');}
 for(const b of document.querySelectorAll('[onclick="sendOneStep()"]')){b.disabled=busy||running||!!lastStatus?.state.inflight||lastStatus?.queue_bytes===0;b.classList.toggle('is-busy',pendingAction==='step');b.setAttribute('aria-busy',pendingAction==='step'?'true':'false');}
}

function toast(message,error=false){const el=qs('#toast');el.textContent=message;el.className=error?'visible error':'visible';clearTimeout(el.timeout);el.timeout=setTimeout(()=>el.className='',6500);}
function log(message){const el=qs('#runLog');const lines=(el.textContent+'\n'+new Date().toLocaleTimeString('ru-RU')+' '+message).split('\n');el.textContent=lines.slice(-250).join('\n');el.scrollTop=el.scrollHeight;}
async function request(action,data=null){
 if(UI_CONFIG.read_only&&data!==null)throw Error('Демонстрация доступна только для чтения. Установите собственную копию для работы.');
 const options={credentials:'same-origin',cache:'no-store',headers:{Accept:'application/json'}};
 if(data!==null){const fd=data instanceof FormData?data:new FormData();if(!(data instanceof FormData))Object.entries(data).forEach(([k,v])=>fd.append(k,v));fd.set('action',action);fd.set('csrf',CSRF);options.method='POST';options.body=fd;}
 const controller=new AbortController();const timeout=setTimeout(()=>controller.abort(),45000);options.signal=controller.signal;
 try{const r=await fetch('?action='+encodeURIComponent(action),options);let value;try{value=await r.json();}catch{throw Error('Сервер вернул неожиданный ответ. Обновите страницу.');}
  if(!r.ok||!value.ok){if(r.status===401){running=false;clearTimeout(timer);}const error=Error(value.error||value.reason||'Не удалось выполнить операцию.');error.status=r.status;throw error;}return value;
 }catch(e){if(e.name==='AbortError')throw Error('Время ожидания истекло. Перед повтором проверьте состояние операции.');throw e;}finally{clearTimeout(timeout);}
}
function setPill(selector,text,kind){const el=qs(selector);el.textContent=text;el.className='pill '+kind;}
function renderStatus(j){
 const previousMetrics=Object.fromEntries(['sentToday','sentHour','totalSent'].map(id=>[id,qs('#'+id).textContent]));lastStatus=j;qs('#emptyQueue').hidden=j.queue_bytes>0;const sim=j.simulation;lastSyncAt=Date.now();qs('#lastSync').textContent='Обновлено '+new Date(lastSyncAt).toLocaleTimeString('ru-RU');qs('#totalSubtitle').textContent=sim?'Проверено без отправки писем':'Подтверждено провайдером';qs('#simulationNotice').hidden=!sim;qs('#sentToday').textContent=sim?j.state.simulated_today:j.state.sent_today;qs('#sentHour').textContent=sim?j.state.simulated_hour:j.state.sent_this_hour;
 qs('#totalSent').textContent=sim?j.state.simulated_total:j.state.total_sent;
 document.querySelectorAll('.card.span3 .label')[0].textContent=sim?'Проверено сегодня':'Отправлено сегодня';document.querySelectorAll('.card.span3 .label')[1].textContent=sim?'Проверено за час':'Отправлено за час';document.querySelectorAll('.card.span3 .label')[2].textContent=sim?'Всего имитаций':'Всего принято API';
 if(UI_CONFIG.read_only){const labels=document.querySelectorAll('.card.span3 .label');labels[0].textContent='В примере за день';labels[1].textContent='В примере за час';labels[2].textContent='Всего в примере';}
 qs('#dailyLimit').textContent=j.effective_daily_limit||'Без ограничений';qs('#pct').textContent=new Intl.NumberFormat('ru-RU',{maximumFractionDigits:1}).format(j.processed_pct);qs('#bar').style.width=j.processed_pct+'%';const progress=qs('[role="progressbar"]');if(progress)progress.setAttribute('aria-valuenow',j.processed_pct);
 qs('#lastMessage').textContent=j.state.last_message||j.state.pause_reason||'Готово';qs('#failedLines').textContent=j.counts.failed_lines;qs('#suppLines').textContent=j.counts.suppression_lines;qs('#unsubLines').textContent=j.counts.unsubscribed_lines;qs('#queueBytes').textContent=new Intl.NumberFormat('ru-RU').format(j.queue_bytes)+' байт · обработано '+new Intl.NumberFormat('ru-RU').format(j.queue_offset)+' байт';
 setPill('#pausedPill',j.state.paused?'Пауза':(running?'Обработка':'Готово к продолжению'),j.state.paused?'warn':'ok');setPill('#curlPill',j.diagnostics.curl?'Модуль cURL: доступен':'Нет модуля cURL',j.diagnostics.curl?'ok':'bad');setPill('#writePill',UI_CONFIG.read_only?(j.diagnostics.data_exists?'Данные примера доступны':'Данные недоступны'):(j.diagnostics.data_writable?'Хранилище доступно':'Ошибка хранилища'),(UI_CONFIG.read_only?j.diagnostics.data_exists:j.diagnostics.data_writable)?'ok':'bad');setPill('#apiPill',sim?'Без отправки':(j.diagnostics.api_key_set?'API настроен':'API не настроен'),sim?'ok':(j.diagnostics.api_key_set?'ok':'bad'));
 qs('#modeBanner').textContent=sim?'Имитация включена. Проверка использует отдельную очередь; реальные отправки и их статистика не меняются.':(j.diagnostics.live_send_allowed?'Режим реальной отправки. Перед запуском проверьте письмо, адреса и ограничения.':'На сервере реальная отправка отключена. Включите имитацию в настройках.');qs('#modeBanner').className='mode-banner '+(sim?'simulation':'live');if(UI_CONFIG.read_only)qs('#modeBanner').textContent='Публичная демонстрация — только просмотр. Все адреса и результаты вымышлены. Отправка писем и любые изменения отключены на сервере.';
 paintActivity();paintControls();qs('#recovery').hidden=!j.state.inflight;if(j.state.inflight)qs('#recoveryText').textContent='Неизвестен результат запроса для '+j.state.inflight.email+'. Сверьте его в журнале SMTP.BZ и выберите результат. Повтор может создать дубликат, если провайдер уже принял письмо.';
 for(const id of ['sentToday','sentHour','totalSent']){const el=qs('#'+id);el.textContent=new Intl.NumberFormat('ru-RU').format(Number(el.textContent));if(previousMetrics[id]!==el.textContent){el.classList.add('has-update');setTimeout(()=>el.classList.remove('has-update'),500);}}
 for(const b of document.querySelectorAll('[onclick="startSending()"]'))b.disabled=running||busy||!!j.state.inflight||j.queue_bytes===0;
 for(const b of document.querySelectorAll('[onclick="pauseSending()"]'))b.disabled=j.state.paused&&!running;
 if(UI_CONFIG.read_only)applyReadOnly();
}
async function loadStatus(){if(statusBusy)return;statusBusy=true;const button=qs('[onclick="loadStatus()"]');button.classList.add('is-busy');button.setAttribute('aria-busy','true');try{renderStatus(await request('status'));}catch(e){if(e.status!==409)toast(e.message,true);}finally{statusBusy=false;button.classList.remove('is-busy');button.removeAttribute('aria-busy');}}
async function action(name,data={}){try{const r=await request(name,data);await loadStatus();return r;}catch(e){toast(e.message,true);throw e;}}
async function startSending(){if(busy||running)return;busy=true;pendingAction='start';paintControls();try{await action('start');beginRun();running=true;log('Обработка запущена');scheduleNext(0);}catch{}finally{busy=false;pendingAction='';if(lastStatus)renderStatus(lastStatus);}}
async function pauseSending(){finishRun();running=false;clearTimeout(timer);paintActivity();try{await action('pause');log('Отправка остановлена');}catch{} }
function scheduleNext(ms){clearTimeout(timer);if(running){const delay=Math.max(500,Math.min(ms||ajaxInterval,60000));nextStepAt=Date.now()+delay;timer=setTimeout(()=>sendOneStep(false),delay);}paintActivity();}
async function sendOneStep(manual=true){
 if(busy)return;if(manual&&running){toast('Автоматическая обработка уже запущена.');return;}busy=true;pendingAction='step';nextStepAt=0;paintControls();paintActivity();let manualStarted=false;
 try{
  if(manual){await request('start',{});manualStarted=true;beginRun();}
  const j=await request('send_step',{});waitUntil=j.wait?Date.now()+j.wait*1000:0;waitingReason=j.wait?(j.message||'Ожидание ограничения'):'';(j.messages||[]).forEach(log);if(j.message)log(j.message);await loadStatus();
  if(j.done||lastStatus?.state.paused){finishRun();running=false;clearTimeout(timer);}else if(running)scheduleNext(j.wait?j.wait*1000:ajaxInterval);
 }catch(e){finishRun();running=false;clearTimeout(timer);log(e.message);toast(e.message,true);}
 finally{if(manualStarted){try{await request('pause',{});}catch(e){toast(e.message,true);}finishRun();}busy=false;pendingAction='';await loadStatus();paintControls();paintActivity();}
}
const sectionInfo={send:['Управление рассылкой','Обработка, очередь получателей и результаты кампании.'],import:['Получатели','Добавляйте адреса и контролируйте качество списка.'],settings:['Настройки кампании','Лимиты, расписание и правила безопасной обработки.'],template:['Редактор письма','Отправитель, содержание и персонализация сообщения.'],logs:['Журналы и выгрузки','Результаты обработки и списки получателей.'],tools:['Инструменты','Проверка письма, исключения и управление очередью.']};
const tabs=[...document.querySelectorAll('.tab')];
function activateTab(tab,focus=false){for(const t of tabs){const on=t===tab;t.classList.toggle('active',on);t.setAttribute('aria-selected',on?'true':'false');t.tabIndex=on?0:-1;const pane=qs('#pane-'+t.dataset.tab);pane.classList.toggle('active',on);pane.setAttribute('role','tabpanel');pane.setAttribute('aria-labelledby',t.id);}if(focus)tab.focus();qs('.app-shell').dataset.section=tab.dataset.tab;const info=sectionInfo[tab.dataset.tab];qs('#pageTitle').textContent=info[0];qs('#pageDescription').textContent=info[1];qs('#sectionCrumb').textContent=tab.textContent.trim();}
tabs.forEach((tab,i)=>{tab.id='tab-'+tab.dataset.tab;tab.addEventListener('click',()=>activateTab(tab));tab.addEventListener('keydown',e=>{let target;if(e.key==='ArrowDown'){e.preventDefault();activateTab(tabs[(i+1)%tabs.length],true);return;}if(e.key==='ArrowUp'){e.preventDefault();activateTab(tabs[(i+tabs.length-1)%tabs.length],true);return;}if(e.key==='ArrowRight')target=tabs[(i+1)%tabs.length];if(e.key==='ArrowLeft')target=tabs[(i+tabs.length-1)%tabs.length];if(e.key==='Home')target=tabs[0];if(e.key==='End')target=tabs.at(-1);if(target){e.preventDefault();activateTab(target,true);}});});activateTab(tabs.find(t=>t.dataset.tab===UI_CONFIG.initial_section)||tabs[0]);
qs('#importForm').addEventListener('submit',async e=>{
 e.preventDefault();const file=e.target.elements.emails.files[0];if(!file)return;if(file.size>5*1024*1024){toast('Файл должен быть не больше 5 МБ.',true);return;}
 const button=e.target.querySelector('button');button.disabled=true;button.classList.add('is-busy');try{const j=await request('import',new FormData(e.target));qs('#importResult').hidden=false;qs('#importResult').textContent=`Добавлено: ${j.added}. Повторов: ${j.duplicates}. Некорректных: ${j.invalid}. Исключено: ${j.suppressed}.`;qs('#importResult').className='success';toast('Импорт завершён');await loadStatus();}catch(e){qs('#importResult').hidden=false;qs('#importResult').textContent=e.message;qs('#importResult').className='danger';}finally{button.disabled=false;button.classList.remove('is-busy');}
});
async function saveSettings(e){e.preventDefault();const form=e.target;const button=form.querySelector('button[type="submit"],button:not([type])');if(button){button.disabled=true;button.classList.add('is-busy');}
 try{const j=await request('save_settings',new FormData(form));ajaxInterval=j.settings.ajax_interval_ms;qs('#hourLimit').textContent=j.settings.max_per_hour||'Без ограничений';toast('Изменения сохранены');log('Настройки сохранены');await loadStatus();}catch(e){toast(e.message,true);}finally{if(button){button.disabled=false;button.classList.remove('is-busy');}}}
async function testSend(){try{const j=await action('test_send',{test_email:qs('#testEmail').value});toast(j.message||'Проверка завершена');log(j.message||'Проверка завершена');}catch{}}
async function addSuppression(){try{await action('add_suppression',{email:qs('#suppressEmail').value});toast('Адрес добавлен в стоп-лист');qs('#suppressEmail').value='';}catch{}}
function ask(message){return new Promise(resolve=>{const dialog=qs('#confirmDialog');qs('#confirmText').textContent=message;dialog.returnValue='cancel';dialog.addEventListener('close',()=>resolve(dialog.returnValue==='confirm'),{once:true});dialog.showModal();});}
async function clearDomainPauses(){if(!await ask('Очистить задержки и паузы доменов? Операция доступна после остановки отправки.'))return;try{await action('clear_domain_pauses');toast('Доменные паузы очищены');}catch{}}
async function resetCursor(){if(!await ask('Начать обработку очереди заново? Подтверждённые отправки и стоп-лист будут пропущены.'))return;try{await action('reset_cursor');toast('Позиция очереди сброшена');}catch{}}
async function redistributeQueue(){if(!await ask('Перераспределить оставшиеся адреса по доменам? Отправка должна быть остановлена.'))return;const el=qs('#redistResult');el.textContent='Выполняется…';try{const j=await action('redistribute');el.textContent=`Готово. Адресов: ${j.total}. Доменов: ${j.domains}.`;}catch(e){el.textContent=e.message;}}
async function resolveDelivery(decision){if(!await ask(decision==='sent'?'Вы подтвердили в журнале провайдера, что письмо принято?':'Вы подтвердили, что провайдер не принял письмо? Адрес будет возвращён в очередь.'))return;try{await action('resolve_delivery',{decision});toast('Результат проверки сохранён');}catch{}}
function previewLetter(){const frame=qs('#letterPreview');const form=qs('#pane-template');let html=form.elements.html.value;if(form.elements.add_unsubscribe_to_body.checked&&!html.includes('{{unsubscribe_url}}')){const link='<p><a href="{{unsubscribe_url}}">Отписаться от рассылки</a></p>';html=/<\/body>/i.test(html)?html.replace(/<\/body>/i,link+'</body>'):html+link;}for(const [key,value] of Object.entries({email:'preview@example.com',domain:'example.com',date:new Date().toLocaleDateString('ru-RU'),subject:form.elements.subject.value,unsubscribe_url:'#unsubscribe'}))html=html.split('{{'+key+'}}').join(value.replace(/[&<>"']/g,c=>({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[c])));frame.srcdoc='<meta http-equiv="Content-Security-Policy" content="default-src \'none\'; style-src \'unsafe-inline\'; img-src data:">'+html;frame.hidden=false;qs('#previewShell').hidden=false;frame.scrollIntoView({behavior:'smooth',block:'nearest'});}
async function logout(){if(UI_CONFIG.read_only){location.href='/';return;}if(running){toast('Сначала остановите обработку.',true);return;}try{await request('logout',{});location.href='/';}catch(e){toast(e.message,true);}}
window.addEventListener('beforeunload',e=>{if(running){e.preventDefault();e.returnValue='';}});

function applyReadOnly(){
 for(const input of document.querySelectorAll('input,textarea,select')){if(['checkbox','file'].includes(input.type)||input.tagName==='SELECT')input.disabled=true;else input.readOnly=true;}
 for(const button of document.querySelectorAll('button')){
  const onclick=button.getAttribute('onclick')||'';
  const allowed=button.classList.contains('tab')||['loadStatus()','previewLetter()','logout()'].includes(onclick)||button.dataset.preview||button.id==='goImport'||button.closest('#confirmDialog');
  if(!allowed){button.disabled=true;button.title='Доступно в собственной установке';}
 }
}
if(UI_CONFIG.read_only){applyReadOnly();qs('#runLog').textContent=UI_CONFIG.demo_log.length?UI_CONFIG.demo_log.join('\n'):'Учебный пример: событий нет.';}
qs('#goImport').addEventListener('click',()=>activateTab(qs('[data-tab="import"]'),true));
qs('#hourLimit').textContent=UI_CONFIG.max_per_hour?new Intl.NumberFormat('ru-RU').format(UI_CONFIG.max_per_hour):'Без ограничений';
let activeEditor=qs('[name="html"]');for(const editor of document.querySelectorAll('.editor-grid textarea'))editor.addEventListener('focus',()=>activeEditor=editor);
for(const chip of document.querySelectorAll('[data-variable]'))chip.addEventListener('click',()=>{const token='{{'+chip.dataset.variable+'}}';const start=activeEditor.selectionStart,end=activeEditor.selectionEnd;activeEditor.setRangeText(token,start,end,'end');activeEditor.dispatchEvent(new Event('input',{bubbles:true}));activeEditor.focus();});
for(const button of document.querySelectorAll('[data-preview]'))button.addEventListener('click',()=>{qs('#previewShell').classList.toggle('mobile',button.dataset.preview==='mobile');for(const b of document.querySelectorAll('[data-preview]'))b.setAttribute('aria-pressed',b===button?'true':'false');});
qs('[name="emails"]').addEventListener('change',e=>{const f=e.target.files[0];qs('#selectedFile').textContent=f?f.name+' · '+new Intl.NumberFormat('ru-RU',{maximumFractionDigits:1}).format(f.size/1024)+' КБ':'Адрес должен быть указан отдельным полем.';});
setInterval(paintActivity,1000);
loadStatus();setInterval(()=>{if(!document.hidden)loadStatus();},15000);
