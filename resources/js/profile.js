import { animate } from 'motion';

const root = document.querySelector('#account-settings[data-profile]');
if (root) initProfile(root);

function initProfile(root) {
    const find = selector => root.querySelector(selector);
    const panels = [...root.querySelectorAll('[data-panel]')];
    const links = root.querySelectorAll('[data-section]');
    function show(id) {
        const next = panels.find(el => el.dataset.panel === id) || panels[0];
        panels.forEach(el => el.hidden = el !== next);
        links.forEach(el => {
            if(el.closest('nav') && el.dataset.section === next.dataset.panel)
                el.setAttribute('aria-current','page');
            else el.removeAttribute('aria-current');
        });
        if(!matchMedia('(prefers-reduced-motion: reduce)').matches){
            animate(next,{opacity:[0.65,1],y:[7,0]},{duration:.22});
        }
        next.querySelector('h2').focus({preventScroll:true});
        if(next.getBoundingClientRect().top < 90 || next.getBoundingClientRect().top > innerHeight*.6)
            window.scrollBy(0,next.getBoundingClientRect().top-110);
    }
    links.forEach(link => link.addEventListener('click', event => {
        if(event.metaKey||event.ctrlKey||event.shiftKey||event.altKey) return;
        event.preventDefault();
        history.pushState(null,'',link.href);
        show(link.dataset.section);
    }));
    window.addEventListener('popstate',()=>show(new URL(location.href).searchParams.get('tab')));
    const personal=find('[data-personal]');
    const email=personal.elements.email;
    const check=find('[data-email-auth]');
    function sync(){
        check.hidden=email.value.trim().toLowerCase()===email.dataset.original;
        personal.elements.current_password.required=!check.hidden;
        personal.elements.current_password.disabled=check.hidden;
    }
    email.addEventListener('input',sync);
    sync();

    const form=find('[data-photo-form]');
    const file=form.elements.photo;
    const image=find('[data-avatar]');
    const original=image.getAttribute('src');
    const message=find('[data-photo-error]');
    let preview;
    form.hidden=!message.textContent.trim();
    image.addEventListener('error',()=>image.hidden=true);
    if(image.complete && !image.naturalWidth) image.hidden=true;
    find('[data-camera]').addEventListener('click', event=>{
        event.preventDefault();
        form.hidden=false;
        file.click();
    });
    function restore(){
        if(preview) URL.revokeObjectURL(preview);
        preview=null;
        if(original) image.src=original;
        else image.removeAttribute('src');
        image.hidden=!original;
        message.textContent='';
    }
    file.addEventListener('change',()=>{
        restore();
        const selected=file.files[0];
        if(!selected) return;
        if(selected.size>2*1024*1024 || !['image/jpeg','image/png','image/webp'].includes(selected.type)){
            file.value='';
            message.textContent='Choose a JPG, PNG or WebP up to 2 MB.';
            return;
        }
        preview=URL.createObjectURL(selected);
        image.src=preview;
        image.hidden=false;
    });
    form.addEventListener('reset',()=>{restore();form.hidden=true;find('[data-camera]').focus();});
}
