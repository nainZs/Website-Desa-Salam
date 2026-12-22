import '../../css/desa-salam/cms.css';
import '../../css/desa-salam/community.css';
const menu=document.querySelector('[data-menu]');const sidebar=document.querySelector('#cms-nav');
menu?.addEventListener('click',()=>{const open=sidebar.classList.toggle('is-open');menu.setAttribute('aria-expanded',String(open));});
// Tekan di luar menu untuk menutupnya di ponsel.
document.addEventListener('click', event => {
    if (sidebar?.classList.contains('is-open') && !event.target.closest('#cms-nav, [data-menu]')) {
        sidebar.classList.remove('is-open');
        menu?.setAttribute('aria-expanded', 'false');
    }
});
document.addEventListener('keydown',event=>{if(event.key==='Escape'){sidebar?.classList.remove('is-open');menu?.setAttribute('aria-expanded','false');}});
const uniqueId = () => crypto.randomUUID?.() ?? Array.from(crypto.getRandomValues(new Uint8Array(16)), n => n.toString(16).padStart(2, '0')).join('');
const uploadedImages=[];
let dirty = false;
const editor = document.querySelector('[data-editor]');
function markDirty() {
    dirty = true;
    const status = document.querySelector('[data-save-status]');
    if (status) {
        status.textContent = 'Ada perubahan yang belum disimpan.';
        status.closest('.cms-save').classList.add('is-dirty');
    }
}
editor?.addEventListener('input', markDirty);
window.addEventListener('beforeunload',event=>{if(dirty){event.preventDefault();event.returnValue='';}});
function updateEmpty(list){const empty=list.querySelector(':scope > [data-empty-list]');if(empty)empty.disabled=!!list.querySelector(':scope > [data-items] > [data-item]');}
document.addEventListener('click',event=>{
 const add=event.target.closest('[data-add]');
 if(add){const list=add.closest('[data-list]');const template=list.querySelector(':scope > template');const wrapper=document.createElement('div');const index='n'+Date.now()+Math.random().toString(16).slice(2);wrapper.innerHTML=template.innerHTML.split(list.dataset.token).join(index);const item=wrapper.firstElementChild;
 item.querySelectorAll('[id]').forEach(el=>{const old=el.id;el.id='field-'+uniqueId();item.querySelectorAll('label').forEach(label=>{if(label.htmlFor===old)label.htmlFor=el.id;});item.querySelectorAll('[aria-describedby="'+old+'"]').forEach(field=>field.setAttribute('aria-describedby',el.id));});
 item.querySelectorAll('[data-image-select]').forEach(select=>uploadedImages.forEach(data=>{if(![...select.options].some(o=>o.value===data.path)){const option=document.createElement('option');option.value=data.path;option.textContent=data.name;option.dataset.url=data.url;select.append(option);}}));
 item.querySelectorAll('input[data-auto-id]').forEach(input=>input.value='item-'+uniqueId());
 const items = list.querySelector(':scope > [data-items]');
 if (list.dataset.prefix === 'data[news]') {
     item.querySelectorAll('input[type=text],textarea').forEach(field => field.value = '');
     const isNotice = add.dataset.kind === 'notice';
     item.querySelector('[name$="[category]"]').value = isNotice ? 'Pengumuman' : '';
     item.querySelector('[name$="[date]"]').value = new Intl.DateTimeFormat('id-ID', { dateStyle:'long', timeZone:'Asia/Jakarta' }).format(new Date());
     item.querySelector('legend').textContent = isNotice ? 'Pengumuman baru' : 'Berita baru';
     items.prepend(item);
 } else {
     items.append(item);
 }
 updateEmpty(list);
 editor.dispatchEvent(new Event('input'));
 item.scrollIntoView({ block:'center' });
 item.querySelector('input:not([type=hidden]),textarea,select')?.focus({preventScroll:true});
 }
 const move=event.target.closest('[data-move]');if(move){const item=move.closest('[data-item]');const previous=item.previousElementSibling;const next=item.nextElementSibling;if(move.dataset.move==='up'&&previous)item.parentElement.insertBefore(item,previous);if(move.dataset.move==='down'&&next)item.parentElement.insertBefore(next,item);markDirty();}
 const remove=event.target.closest('[data-remove]');if(remove&&confirm('Ditandai untuk dihapus. Perubahan berlaku setelah disimpan. Lanjutkan?')){const list=remove.closest('[data-list]');remove.closest('[data-item]').remove();updateEmpty(list);markDirty();}
});
editor?.addEventListener('submit',()=>{
 // Renumber every list, including nested requirement lists, before native form submission.
 function renumber(list){const prefix=list.dataset.prefix;const items=[...list.querySelector(':scope > [data-items]').children];items.forEach((item,i)=>{const first=item.querySelector('[name]');if(!first)return;const old=first.name.slice(prefix.length+1).split(']')[0];const from=prefix+'['+old+']',to=prefix+'['+i+']';
 item.querySelectorAll('[name]').forEach(el=>{if(el.name.startsWith(from))el.name=to+el.name.slice(from.length);});
 item.querySelectorAll('[data-list]').forEach(child=>{if(child.dataset.prefix.startsWith(from))child.dataset.prefix=to+child.dataset.prefix.slice(from.length);});
 item.querySelectorAll('[data-list]').forEach(child=>{if(!child.parentElement.closest('[data-list]')||child.parentElement.closest('[data-list]')===list)renumber(child);});});updateEmpty(list);}
 editor.querySelectorAll('[data-list]').forEach(list=>{if(!list.parentElement.closest('[data-list]'))renumber(list);});dirty=false;
});
const baseImages=new URL('/assets/desa-salam/images/',location.origin);
document.addEventListener('change',event=>{if(event.target.matches('[data-image-select]')){const select=event.target;const option=select.selectedOptions[0];select.closest('.cms-field').querySelector('[data-preview]').src=option.dataset.url||new URL(encodeURIComponent(select.value),baseImages).href;markDirty();}});
for(const form of document.querySelectorAll('[data-upload]'))form.addEventListener('submit',async event=>{event.preventDefault();const status=form.querySelector('[data-upload-status]');const button=form.querySelector('button');button.disabled=true;status.textContent='Mengunggah gambar…';try{const response=await fetch(form.action,{method:'POST',body:new FormData(form),headers:{Accept:'application/json'}});const data=await response.json();if(!response.ok)throw new Error(Object.values(data.errors||{}).flat().join(' ')||data.message||'Unggah gagal.');uploadedImages.push(data);document.querySelectorAll('[data-image-select]').forEach(select=>{const option=document.createElement('option');option.value=data.path;option.textContent=data.name;option.dataset.url=data.url;select.append(option);});const figure=document.createElement('figure');const img=document.createElement('img');img.src=data.url;img.alt=data.name;const caption=document.createElement('figcaption');caption.textContent=data.name;figure.append(img,caption);document.querySelector('[data-media-grid]').prepend(figure);status.textContent='Berhasil diunggah. Pilih gambar ini pada kolom yang ingin diganti, lalu simpan perubahan.';form.reset();}catch(error){status.textContent=error.message;}finally{button.disabled=false;}});

const search=document.getElementById('admin-menu-search');search?.addEventListener('input',()=>{const q=search.value.trim().toLocaleLowerCase('id');document.querySelectorAll('#cms-nav nav a:not([aria-disabled])').forEach(a=>a.hidden=!!q&&!a.textContent.toLocaleLowerCase('id').includes(q));});

document.querySelectorAll('[data-add-notice],[data-add-news]').forEach(button => button.addEventListener('click', () => {
    const list = document.querySelector('[data-prefix="data[news]"]');
    list.closest('details').open = true;
    const add = list.querySelector(':scope > [data-add]');
    add.dataset.kind = button.hasAttribute('data-add-notice') ? 'notice' : 'news';
    add.click();
    delete add.dataset.kind;
}));
