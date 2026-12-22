const nav=document.querySelector('.main-nav');const menuButton=document.querySelector('.menu-toggle');
function closeMenu(){nav?.classList.remove('is-open');menuButton?.setAttribute('aria-expanded','false');menuButton?.setAttribute('aria-label','Buka navigasi');}
menuButton?.addEventListener('click',()=>{const open=menuButton.getAttribute('aria-expanded')!=='true';nav?.classList.toggle('is-open',open);menuButton.setAttribute('aria-expanded',String(open));menuButton.setAttribute('aria-label',open?'Tutup navigasi':'Buka navigasi');});
nav?.addEventListener('click',e=>{if(e.target.closest('a'))closeMenu();});document.addEventListener('click',e=>{if(!e.target.closest('.nav-row'))closeMenu();});document.addEventListener('keydown',e=>{if(e.key==='Escape'&&nav?.classList.contains('is-open')){closeMenu();menuButton?.focus();}});window.matchMedia('(min-width:961px)').addEventListener('change',closeMenu);
// Keep reset controls beside the result count so filters can be undone in one step.
document.querySelectorAll('[data-filter-scope]').forEach(scope => {
    const input = scope.querySelector('[data-search-input]');
    const select = scope.querySelector('[data-category-filter]');
    const tabs = [...scope.querySelectorAll('[data-category-tab]')];
    const cards = [...scope.querySelectorAll('[data-search-item]')];
    const status = scope.querySelector('[data-result-count]');
    const reset = document.createElement('button');
    reset.type = 'button';
    reset.className = 'filter-reset';
    reset.textContent = 'Reset filter';
    reset.hidden = true;
    if (status) {
        const summary = document.createElement('div');
        summary.className = 'filter-summary';
        status.before(summary);
        summary.append(status, reset);
    }
    let tabCategory = '';
    function filter() {
        const q = (input?.value || '').trim().toLocaleLowerCase('id');
        const category = select?.value || tabCategory;
        let count = 0;
        cards.forEach(card => {
            const show = card.dataset.search.toLocaleLowerCase('id').includes(q)
                && (!category || card.dataset.category === category);
            card.hidden = !show;
            if (show) count++;
        });
        if (status) status.textContent = `${count} dari ${cards.length} hasil ditampilkan`;
        reset.hidden = !q && !category;
        const empty = scope.querySelector('[data-empty-state]');
        if (empty) empty.hidden = count !== 0;
    }
    reset.addEventListener('click', () => {
        if (input) input.value = '';
        if (select) select.value = '';
        tabCategory = '';
        tabs.forEach(tab => tab.setAttribute('aria-pressed', String(tab.dataset.categoryTab === '')));
        filter();
        (input || tabs[0] || select)?.focus();
    });
    input?.addEventListener('input', filter);
    select?.addEventListener('change', filter);
    tabs.forEach(tab => tab.addEventListener('click', () => {
        tabCategory = tab.dataset.categoryTab;
        tabs.forEach(t => t.setAttribute('aria-pressed', String(t === tab)));
        filter();
    }));
    filter();
});
const dialog=document.querySelector('#detail-dialog');const body=document.querySelector('#dialog-body');let opener;
function title(text){const el=document.createElement('h2');el.id='dialog-title';el.textContent=text;return el;}function para(text,cls=''){const el=document.createElement('p');el.textContent=text;if(cls)el.className=cls;return el;}function open(button){opener=button;dialog?.classList.remove('gallery-dialog');dialog?.showModal();document.documentElement.classList.add('dialog-open');}
document.querySelectorAll('[data-info-title]').forEach(button=>button.addEventListener('click',()=>{body.replaceChildren(title(button.dataset.infoTitle),para(button.dataset.infoText));open(button);}));
// Gallery navigation is limited to photographs visible in the selected category.
let galleryItems = [], galleryIndex = 0;
function showGalleryImage(index) {
    galleryIndex = index;
    const item = galleryItems[index];
    const img = document.createElement('img');
    img.src = item.dataset.gallerySrc;
    img.alt = item.dataset.galleryCaption;
    img.className = 'dialog-image';
    img.decoding = 'async';
    const controls = document.createElement('div');
    controls.className = 'gallery-controls';
    const previous = document.createElement('button');
    previous.type = 'button';
    previous.className = 'button button-outline';
    previous.textContent = '← Sebelumnya';
    previous.setAttribute('aria-label', 'Foto sebelumnya');
    previous.disabled = index === 0;
    previous.addEventListener('click', () => navigateGallery(index - 1, 'previous'));
    const counter = document.createElement('span');
    counter.className = 'gallery-counter';
    counter.setAttribute('role', 'status');
    counter.textContent = `${index + 1} dari ${galleryItems.length} foto`;
    const next = document.createElement('button');
    next.type = 'button';
    next.className = 'button button-outline';
    next.textContent = 'Berikutnya →';
    next.setAttribute('aria-label', 'Foto berikutnya');
    next.disabled = index === galleryItems.length - 1;
    next.addEventListener('click', () => navigateGallery(index + 1, 'next'));
    controls.append(previous, counter, next);
    body.replaceChildren(title(item.dataset.galleryCaption), img, controls);
}
function navigateGallery(index, direction) {
    if (index < 0 || index >= galleryItems.length) return;
    showGalleryImage(index);
    const buttons = body.querySelectorAll('.gallery-controls button');
    const target = direction === 'previous' ? buttons[0] : buttons[1];
    (target.disabled ? body.querySelector('.gallery-controls button:not(:disabled)') : target)?.focus();
}
document.querySelectorAll('[data-gallery-src]').forEach(button => button.addEventListener('click', () => {
    galleryItems = [...document.querySelectorAll('[data-gallery-src]')].filter(item => !item.closest('[hidden]'));
    showGalleryImage(galleryItems.indexOf(button));
    open(button);
    dialog.classList.add('gallery-dialog');
}));
dialog?.addEventListener('keydown', event => {
    if (!dialog.classList.contains('gallery-dialog') || event.altKey || event.ctrlKey || event.metaKey) return;
    if (event.key === 'ArrowLeft') {
        event.preventDefault();
        navigateGallery(galleryIndex - 1, 'previous');
    } else if (event.key === 'ArrowRight') {
        event.preventDefault();
        navigateGallery(galleryIndex + 1, 'next');
    }
});
document.querySelectorAll('[data-service]').forEach(button=>button.addEventListener('click',()=>{const template=document.getElementById('syarat-'+button.dataset.service);if(!template)return;body.replaceChildren(template.content.cloneNode(true));open(button);}));
document.querySelector('.dialog-close')?.addEventListener('click',()=>dialog.close());dialog?.addEventListener('close',()=>{document.documentElement.classList.remove('dialog-open');opener?.focus();});dialog?.addEventListener('click',e=>{if(e.target===dialog){const r=dialog.getBoundingClientRect();if(e.clientX<r.left||e.clientX>r.right||e.clientY<r.top||e.clientY>r.bottom)dialog.close();}});
const backTop=document.querySelector('.back-top');function updateTop(){if(backTop)backTop.hidden=window.scrollY<600;}window.addEventListener('scroll',updateTop,{passive:true});updateTop();backTop?.addEventListener('click',()=>{document.getElementById('konten')?.focus({preventScroll:true});window.scrollTo({top:0,behavior:matchMedia('(prefers-reduced-motion:reduce)').matches?'instant':'smooth'});});

const reviewForm = document.querySelector('#tulis-ulasan');
if (reviewForm) {
    const comment = reviewForm.querySelector('#review-comment');
    const updateReview = () => {
        const selection = reviewForm.querySelector('input[name="rating"]:checked');
        reviewForm.querySelector('[data-rating-label]').textContent = selection?.closest('label').title || 'Pilih bintang';
        reviewForm.querySelector('[data-length]').textContent = comment.value.length + ' / 600';
    };
    reviewForm.addEventListener('input', updateReview);
    window.addEventListener('pageshow', updateReview);
    updateReview();
}

// Pesan singkat saat nomor WhatsApp penjual belum diisi.
const toast = document.querySelector('.toast');
let toastTimer;
document.querySelectorAll('[data-no-whatsapp]').forEach(button => button.addEventListener('click', () => {
    toast.hidden = false;
    toast.textContent = `Nomor WhatsApp ${button.dataset.noWhatsapp} belum tersedia.`;
    clearTimeout(toastTimer);
    toastTimer = setTimeout(() => { toast.hidden = true; }, 4000);
}));
