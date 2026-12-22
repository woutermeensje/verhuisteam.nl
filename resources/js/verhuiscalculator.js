// Verhuiskosten-calculator: formulier in stappen, foto's verkleinen en de indicatie tonen.

const MAX_PHOTO_SIDE = 1600;
const POSTCODE = /^\s*[1-9][0-9]{3}\s*[a-zA-Z]{2}\s*$/;

const euro = (value, decimals = 0) => new Intl.NumberFormat('nl-NL', {
    style: 'currency', currency: 'EUR', minimumFractionDigits: decimals, maximumFractionDigits: decimals,
}).format(value);

const number = (value, decimals = 0) => new Intl.NumberFormat('nl-NL', { maximumFractionDigits: decimals }).format(value);

// Verklein een foto in de browser, zodat het uploaden snel gaat.
const resizePhoto = (file) => new Promise((resolve) => {
    const url = URL.createObjectURL(file);
    const img = new Image();
    img.onload = () => {
        URL.revokeObjectURL(url);
        const scale = Math.min(1, MAX_PHOTO_SIDE / Math.max(img.width, img.height));
        if (scale === 1 && file.size < 1.5 * 1024 * 1024) {
            resolve(file);
            return;
        }
        const canvas = document.createElement('canvas');
        canvas.width = Math.round(img.width * scale);
        canvas.height = Math.round(img.height * scale);
        canvas.getContext('2d').drawImage(img, 0, 0, canvas.width, canvas.height);
        canvas.toBlob(
            (blob) => resolve(blob ? new File([blob], file.name.replace(/\.\w+$/, '') + '.jpg', { type: 'image/jpeg' }) : file),
            'image/jpeg',
            0.82,
        );
    };
    img.onerror = () => {
        URL.revokeObjectURL(url);
        resolve(file);
    };
    img.src = url;
});

const initializeMoveCalculator = (form) => {
    const steps = [...form.querySelectorAll('[data-mc-step]')];
    const progress = [...form.querySelectorAll('[data-mc-progress]')];
    const prev = form.querySelector('[data-mc-prev]');
    const next = form.querySelector('[data-mc-next]');
    const submit = form.querySelector('[data-mc-submit]');
    const nav = form.querySelector('[data-mc-nav]');
    const errors = form.querySelector('[data-mc-errors]');
    const photoInput = form.querySelector('[data-mc-photos]');
    const thumbs = form.querySelector('[data-mc-thumbs]');
    const dropzone = form.querySelector('[data-mc-dropzone]');
    const template = document.querySelector('[data-mc-result-template]');
    const lastInputStep = steps.length - 2;
    let photos = [];
    let current = 0;

    const value = (name) => form.querySelector(`[name="${name}"]:checked`)?.value;

    // Velden van verborgen onderdelen uitschakelen, zodat ze niet worden meegestuurd.
    const setSection = (selector, visible) => {
        form.querySelectorAll(selector).forEach((el) => {
            el.hidden = ! visible;
            el.querySelectorAll('input, select, textarea').forEach((input) => { input.disabled = ! visible; });
        });
    };

    const syncSections = () => {
        const intern = value('move_type') === 'intern';
        const zakelijk = value('customer_type') === 'zakelijk';
        setSection('[data-mc-extern]', ! intern);
        setSection('[data-mc-particulier]', ! zakelijk);
        setSection('[data-mc-zakelijk]', zakelijk);
        form.querySelector('[data-mc-from-title]').textContent = intern ? 'Adres' : 'Huidig adres';
    };

    const showErrors = (messages) => {
        errors.hidden = messages.length === 0;
        const list = document.createElement('ul');
        messages.forEach((m) => {
            const li = document.createElement('li');
            li.textContent = m;
            list.append(li);
        });
        errors.replaceChildren(...(messages.length ? [list] : []));
        if (messages.length) {
            errors.scrollIntoView({ behavior: 'smooth', block: 'center' });
        }
    };

    const goTo = (index, scroll = true) => {
        current = index;
        steps.forEach((step, i) => { step.hidden = i !== index; });
        progress.forEach((item, i) => {
            item.classList.toggle('is-active', i === index);
            item.classList.toggle('is-done', i < index);
        });
        const onResult = index === steps.length - 1;
        nav.hidden = onResult;
        prev.hidden = index === 0;
        next.hidden = index >= lastInputStep;
        submit.hidden = index !== lastInputStep;
        showErrors([]);
        if (scroll) {
            form.scrollIntoView({ behavior: 'smooth', block: 'start' });
        }
    };

    const validateStep = (index) => {
        const messages = [];
        if (index === 1) {
            form.querySelectorAll('input[name$="_postcode"]:not(:disabled)').forEach((input) => {
                if (! POSTCODE.test(input.value)) {
                    messages.push('Vul een geldige postcode in, bijvoorbeeld 2291 NS.');
                }
            });
        }
        return [...new Set(messages)];
    };

    // Foto's
    const renderThumbs = () => {
        thumbs.innerHTML = '';
        photos.forEach((file, i) => {
            const li = document.createElement('li');
            const img = document.createElement('img');
            img.src = URL.createObjectURL(file);
            img.alt = `Foto ${i + 1}`;
            img.onload = () => URL.revokeObjectURL(img.src);
            const remove = document.createElement('button');
            remove.type = 'button';
            remove.setAttribute('aria-label', `Foto ${i + 1} verwijderen`);
            remove.textContent = '×';
            remove.addEventListener('click', () => {
                photos.splice(i, 1);
                renderThumbs();
            });
            li.append(img, remove);
            thumbs.append(li);
        });
    };

    const addPhotos = async (files) => {
        const max = 10;
        const images = [...files].filter((f) => f.type.startsWith('image/'));
        const room = max - photos.length;
        if (images.length > room) {
            showErrors([`Je kunt maximaal ${max} foto's toevoegen.`]);
        }
        const resized = await Promise.all(images.slice(0, Math.max(0, room)).map(resizePhoto));
        photos = photos.concat(resized);
        renderThumbs();
    };

    photoInput.addEventListener('change', () => {
        addPhotos(photoInput.files);
        photoInput.value = '';
    });
    ['dragenter', 'dragover'].forEach((type) => dropzone.addEventListener(type, (e) => {
        e.preventDefault();
        dropzone.classList.add('is-dragging');
    }));
    ['dragleave', 'drop'].forEach((type) => dropzone.addEventListener(type, () => dropzone.classList.remove('is-dragging')));
    dropzone.addEventListener('drop', (e) => {
        e.preventDefault();
        addPhotos(e.dataTransfer.files);
    });

    // Resultaat
    const renderResult = (r) => {
        const output = form.querySelector('[data-mc-output]');
        output.replaceChildren(template.content.cloneNode(true));
        const set = (key, text) => { output.querySelector(`[data-r="${key}"]`).textContent = text; };

        set('low', euro(r.range.low));
        set('high', euro(r.range.high));
        set('volume', number(r.volume_m3, 1));
        set('movers', r.movers);
        set('hours', number(r.hours, 1));
        set('distance', r.distance_km ? ` · ${number(r.distance_km)} km` : '');
        set('subtotal', euro(r.subtotal, 2));
        set('vat-pct', r.vat_percentage);
        set('vat', euro(r.vat, 2));
        set('total', euro(r.total, 2));

        const lines = output.querySelector('[data-r="lines"]');
        r.lines.forEach((line) => {
            const tr = document.createElement('tr');
            const th = document.createElement('th');
            const td = document.createElement('td');
            th.textContent = line.label;
            td.textContent = euro(line.amount, 2);
            tr.append(th, td);
            lines.append(tr);
        });

        if (r.ai) {
            output.querySelector('[data-r="ai"]').hidden = false;
            const list = output.querySelector('[data-r="ai-items"]');
            r.ai.items.forEach((item) => {
                const li = document.createElement('li');
                li.textContent = `${item.quantity}× ${item.name}`;
                const small = document.createElement('small');
                small.textContent = `${number(item.quantity * item.m3_each, 1)} m³`;
                li.append(small);
                list.append(li);
            });
            set('ai-notes', `${r.ai.notes} (Zekerheid van de schatting: ${r.ai.confidence}.)`);
        }

        const assumptions = output.querySelector('[data-r="assumptions"]');
        r.assumptions.forEach((text) => {
            const li = document.createElement('li');
            li.textContent = text;
            assumptions.append(li);
        });

        output.querySelector('[data-mc-restart]').addEventListener('click', () => goTo(0));
    };

    const loading = form.querySelector('[data-mc-loading]');
    const loadingText = form.querySelector('[data-mc-loading-text]');

    form.addEventListener('submit', async (event) => {
        event.preventDefault();

        // Enter in een veld vóór de laatste stap: ga naar de volgende stap.
        if (current < lastInputStep) {
            next.click();
            return;
        }

        const data = new FormData(form);
        data.delete('photos[]');
        photos.forEach((file) => data.append('photos[]', file, file.name));

        goTo(steps.length - 1);
        form.querySelector('[data-mc-output]').replaceChildren();
        loading.hidden = false;
        loadingText.textContent = photos.length
            ? `We bekijken je ${photos.length === 1 ? 'foto' : `${photos.length} foto's`} en maken je schatting. Dit kan tot een minuut duren…`
            : 'We maken je schatting…';

        try {
            const response = await fetch(form.action, {
                method: 'POST',
                body: data,
                headers: { Accept: 'application/json' },
            });
            const json = await response.json().catch(() => ({}));
            loading.hidden = true;

            if (response.status === 422) {
                const fields = Object.keys(json.errors || {});
                const stepOf = (field) => {
                    const input = form.querySelector(`[name^="${field.split('.')[0]}"]`);
                    const step = input?.closest('[data-mc-step]');
                    return step ? Number(step.dataset.mcStep) : 0;
                };
                goTo(Math.min(...fields.map(stepOf), lastInputStep));
                showErrors([...new Set(Object.values(json.errors).flat())]);
                return;
            }
            if (! response.ok) {
                throw new Error(response.status === 429 ? 'Te veel berekeningen achter elkaar. Probeer het over een minuut opnieuw.' : 'Er ging iets mis.');
            }
            renderResult(json);
        } catch (error) {
            loading.hidden = true;
            goTo(lastInputStep);
            showErrors([error.message && error.message !== 'Failed to fetch' ? error.message : 'Er ging iets mis bij het berekenen. Probeer het opnieuw.']);
        }
    });

    next.addEventListener('click', () => {
        const messages = validateStep(current);
        if (messages.length) {
            showErrors(messages);
            return;
        }
        goTo(current + 1);
    });
    prev.addEventListener('click', () => goTo(current - 1));
    form.querySelectorAll('[name="move_type"], [name="customer_type"]').forEach((input) => input.addEventListener('change', syncSections));

    syncSections();
    goTo(0, false);
};

document.addEventListener('DOMContentLoaded', () => {
    document.querySelectorAll('[data-move-calc]').forEach(initializeMoveCalculator);
});
