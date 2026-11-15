'use strict';
document.querySelector('.installer-notice--error')?.focus();
const mode=document.querySelector('#installer-storage-mode'),path=document.querySelector('#installer-storage-path');
function storageMode(){if(path&&mode)path.hidden=mode.value!=='external';}
mode?.addEventListener('change',storageMode);storageMode();
document.querySelectorAll('form').forEach(form=>form.addEventListener('submit',event=>{
 if(event.submitter?.value==='install'){
  event.submitter.setAttribute('aria-busy','true');
  // Сохраняем действие кнопки в данных формы до её отключения.
  requestAnimationFrame(()=>{event.submitter.disabled=true;});
 }
}));
