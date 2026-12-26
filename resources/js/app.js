const registration = document.querySelector('[data-registration-form]');
if (registration) {
    const poli = registration.querySelector('#id_poli');
    const jadwal = registration.querySelector('#id_jadwal');
    const visitDate = registration.querySelector('#tanggal_periksa');
    const validateVisitDate = () => {
        const day = jadwal.selectedOptions[0]?.dataset.day;
        const selectedDate = new Date(`${visitDate.value}T00:00:00`);
        visitDate.setCustomValidity(day !== undefined && visitDate.value && selectedDate.getDay() !== Number(day) ? 'Pilih tanggal sesuai hari praktik dokter.' : '');
    };
    const updateVisitDate = () => {
        const day = jadwal.selectedOptions[0]?.dataset.day;
        if (day === undefined) { visitDate.setCustomValidity(''); return; }
        const currentDate = new Date(`${visitDate.value}T00:00:00`);
        if (!visitDate.value || visitDate.value < visitDate.min || currentDate.getDay() !== Number(day)) {
            const nextDate = new Date(`${visitDate.min}T00:00:00`);
            nextDate.setDate(nextDate.getDate() + (Number(day) - nextDate.getDay() + 7) % 7);
            visitDate.value = `${nextDate.getFullYear()}-${String(nextDate.getMonth() + 1).padStart(2, '0')}-${String(nextDate.getDate()).padStart(2, '0')}`;
        }
        validateVisitDate();
    };
    const updateSchedules = () => {
        for (const option of jadwal.options) {
            if (!option.value) continue;
            option.hidden = option.dataset.poli !== poli.value;
            option.disabled = option.hidden;
        }
        if (jadwal.selectedOptions[0]?.disabled) jadwal.value = '';
        updateVisitDate();
    };
    visitDate.addEventListener('change', validateVisitDate);
    jadwal.addEventListener('change', updateVisitDate);
    poli.addEventListener('change', updateSchedules);
    updateSchedules();
}

const examination = document.querySelector('[data-examination-form]');
if (examination) {
    const picker = examination.querySelector('#pilih_obat');
    const hidden = examination.querySelector('#obat_json');
    const selected = examination.querySelector('[data-selected-medicines]');
    const medicines = new Map();
    const quantities = new Map();
    const money = amount => `Rp ${new Intl.NumberFormat('id-ID').format(amount)}`;
    for (const option of picker.options) {
        if (option.value) medicines.set(option.value, { name: option.dataset.name, price: Number(option.dataset.price), stock: Number(option.dataset.stock) });
    }
    try {
        const restored = JSON.parse(hidden.value);
        if (Array.isArray(restored)) {
            for (const item of restored) {
                const id = String(typeof item === 'number' ? item : item?.id);
                const quantity = typeof item === 'number' ? 1 : Number(item?.jumlah);
                if (medicines.has(id)) quantities.set(id, Number.isInteger(quantity) && quantity > 0 ? quantity : 1);
            }
        }
    } catch { /* Invalid previous JSON leaves the medicine selection empty. */ }
    const updateTotals = () => {
        let total = 0;
        for (const [id, quantity] of quantities) total += medicines.get(id).price * quantity;
        hidden.value = JSON.stringify([...quantities].map(([id, quantity]) => ({ id: Number(id), jumlah: quantity })));
        examination.querySelector('[data-medicine-total]').textContent = money(total);
        examination.querySelector('[data-examination-total]').textContent = money(total + Number(examination.querySelector('[data-service-fee]').dataset.serviceFee));
    };
    const render = () => {
        selected.replaceChildren();
        if (!quantities.size) {
            const empty = document.createElement('p');
            empty.className = 'p-5 text-center text-sm text-slate-400';
            empty.textContent = 'Belum ada obat yang dipilih.';
            selected.append(empty);
        }
        for (const [id, quantity] of quantities) {
            const medicine = medicines.get(id);
            const row = document.createElement('div');
            row.className = 'flex flex-wrap items-center justify-between gap-3 border-b border-slate-100 px-4 py-4 last:border-0';
            const description = document.createElement('div');
            const name = document.createElement('p');
            name.className = 'text-sm font-medium text-slate-700';
            name.textContent = medicine.name;
            const availability = document.createElement('p');
            availability.className = 'mt-1 text-xs text-slate-400';
            availability.textContent = `${money(medicine.price)} / unit · Stok ${medicine.stock}`;
            description.append(name, availability);
            const actions = document.createElement('div');
            actions.className = 'flex flex-wrap items-center gap-3';
            const quantityInput = document.createElement('input');
            quantityInput.type = 'number';
            quantityInput.min = '1';
            quantityInput.max = String(medicine.stock);
            quantityInput.step = '1';
            quantityInput.required = true;
            quantityInput.value = String(quantity);
            quantityInput.className = 'field w-20 px-2 py-2 text-center';
            quantityInput.setAttribute('aria-label', `Jumlah ${medicine.name}`);
            const price = document.createElement('span');
            price.className = 'text-sm font-semibold text-indigo-600';
            price.textContent = money(medicine.price * quantity);
            quantityInput.addEventListener('input', () => {
                const amount = Number(quantityInput.value);
                if (quantityInput.validity.valid && Number.isInteger(amount)) {
                    quantities.set(id, amount);
                    price.textContent = money(medicine.price * amount);
                    updateTotals();
                }
            });
            const remove = document.createElement('button');
            remove.type = 'button';
            remove.className = 'rounded px-2 py-1 text-sm text-red-500 hover:bg-red-50';
            remove.textContent = 'Hapus';
            remove.setAttribute('aria-label', `Hapus ${medicine.name}`);
            remove.addEventListener('click', () => { quantities.delete(id); render(); });
            actions.append(quantityInput, price, remove);
            row.append(description, actions);
            selected.append(row);
        }
        updateTotals();
    };
    examination.querySelector('[data-add-medicine]').addEventListener('click', () => {
        if (!picker.value || medicines.get(picker.value).stock < 1) { picker.focus(); return; }
        if (!quantities.has(picker.value)) quantities.set(picker.value, 1);
        picker.value = '';
        render();
    });
    render();
}

for (const form of document.querySelectorAll('form[data-confirm]')) {
    form.addEventListener('submit', event => {
        if (!window.confirm(form.dataset.confirm)) event.preventDefault();
    });
}

const accountMenu = document.querySelector('[data-account-menu]');
if (accountMenu) {
    document.addEventListener('click', event => {
        if (!accountMenu.contains(event.target)) accountMenu.open = false;
    });
    document.addEventListener('keydown', event => {
        if (event.key === 'Escape' && accountMenu.open) {
            accountMenu.open = false;
            accountMenu.querySelector('summary').focus();
        }
    });
    document.addEventListener('focusin', event => {
        if (!accountMenu.contains(event.target)) accountMenu.open = false;
    });
}

for (const button of document.querySelectorAll('[data-toggle-password]')) {
    button.addEventListener('click', () => {
        const input = document.getElementById(button.dataset.togglePassword);
        const isVisible = input.type === 'password';
        input.type = isVisible ? 'text' : 'password';
        button.textContent = isVisible ? 'Sembunyikan' : 'Lihat';
        button.setAttribute('aria-pressed', String(isVisible));
        const label = document.querySelector(`label[for="${input.id}"]`).textContent.replace('*', '').trim().toLowerCase();
        button.setAttribute('aria-label', `${isVisible ? 'Sembunyikan' : 'Tampilkan'} ${label}`);
    });
}

const registrationGuide = document.getElementById('registration-guide');
const registrationGuideButton = document.querySelector('[data-registration-guide-open]');
if (registrationGuide && registrationGuideButton) {
    registrationGuideButton.addEventListener('click', () => {
        registrationGuide.showModal();
        document.documentElement.classList.add('overflow-hidden');
    });
    for (const button of registrationGuide.querySelectorAll('[data-registration-guide-close]')) {
        button.addEventListener('click', () => registrationGuide.close());
    }
    registrationGuide.addEventListener('close', () => {
        document.documentElement.classList.remove('overflow-hidden');
    });
    registrationGuide.addEventListener('click', event => {
        if (event.target !== registrationGuide) return;
        const bounds = registrationGuide.getBoundingClientRect();
        if (event.clientX < bounds.left || event.clientX > bounds.right || event.clientY < bounds.top || event.clientY > bounds.bottom) {
            registrationGuide.close();
        }
    });
}
