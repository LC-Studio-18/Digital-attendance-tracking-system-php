(() => {
    function enhanceDepartmentSelect(select) {
        if (select.dataset.departmentDropdownEnhanced === 'true') {
            return;
        }

        select.dataset.departmentDropdownEnhanced = 'true';
        const labels = Array.from(select.labels || []);
        const wrapper = document.createElement('div');
        wrapper.className = 'department-dropdown';

        select.parentNode.insertBefore(wrapper, select);
        wrapper.appendChild(select);

        const trigger = document.createElement('button');
        trigger.id = `${select.id}-trigger`;
        trigger.type = 'button';
        trigger.className = 'department-dropdown__trigger';
        trigger.setAttribute('role', 'combobox');
        trigger.setAttribute('aria-haspopup', 'listbox');
        trigger.setAttribute('aria-expanded', 'false');
        trigger.setAttribute('aria-controls', `${select.id}-listbox`);

        if (labels.length > 0) {
            const label = labels[0];
            if (!label.id) {
                label.id = `${select.id}-label`;
            }
            label.htmlFor = trigger.id;
            trigger.setAttribute('aria-labelledby', label.id);
        } else {
            trigger.setAttribute(
                'aria-label',
                select.getAttribute('aria-label') || 'Department'
            );
        }

        const describedBy = select.getAttribute('aria-describedby');
        if (describedBy) {
            trigger.setAttribute('aria-describedby', describedBy);
        }
        if (select.getAttribute('aria-required') === 'true') {
            trigger.setAttribute('aria-required', 'true');
        }

        const value = document.createElement('span');
        value.className = 'department-dropdown__value';

        const chevron = document.createElement('span');
        chevron.className = 'department-dropdown__chevron';
        chevron.setAttribute('aria-hidden', 'true');

        trigger.append(value, chevron);

        const listbox = document.createElement('div');
        listbox.id = `${select.id}-listbox`;
        listbox.className = 'department-dropdown__panel';
        listbox.setAttribute('role', 'listbox');
        listbox.setAttribute('aria-label', 'Department options');
        listbox.hidden = true;

        const selectOptions = Array.from(select.options).filter(
            (option) => !select.hasAttribute('data-hide-empty-option') || option.value !== ''
        );
        const options = selectOptions.map((option, index) => {
            const item = document.createElement('button');
            item.id = `${listbox.id}-option-${index}`;
            item.type = 'button';
            item.className = 'department-dropdown__option';
            item.setAttribute('role', 'option');
            item.setAttribute('aria-selected', option.selected ? 'true' : 'false');
            item.tabIndex = -1;
            item.textContent = option.textContent.trim();
            item.disabled = option.disabled;

            item.addEventListener('click', () => {
                if (select.disabled || option.disabled) {
                    return;
                }

                select.value = option.value;
                select.dispatchEvent(new Event('input', { bubbles: true }));
                select.dispatchEvent(new Event('change', { bubbles: true }));
                syncFromSelect();
                closeDropdown(true);
            });

            listbox.appendChild(item);
            return item;
        });

        wrapper.appendChild(trigger);
        document.body.appendChild(listbox);

        select.classList.add('department-dropdown__native');
        select.setAttribute('aria-hidden', 'true');
        select.tabIndex = -1;

        function positionDropdown() {
            if (listbox.hidden) {
                return;
            }

            const triggerRect = trigger.getBoundingClientRect();
            const edgePadding = 8;
            const gap = 6;
            const viewportWidth = document.documentElement.clientWidth;
            const viewportHeight = document.documentElement.clientHeight;
            const panelWidth = Math.min(
                listbox.offsetWidth,
                Math.max(0, viewportWidth - edgePadding * 2)
            );
            const spaceBelow = Math.max(0, viewportHeight - triggerRect.bottom - gap - edgePadding);
            const spaceAbove = Math.max(0, triggerRect.top - gap - edgePadding);
            const naturalHeight = Math.min(listbox.scrollHeight, 270);
            const opensAbove = spaceBelow < Math.min(naturalHeight, 160) && spaceAbove > spaceBelow;
            const availableHeight = opensAbove ? spaceAbove : spaceBelow;
            const panelHeight = Math.min(naturalHeight, availableHeight);
            const maxLeft = Math.max(edgePadding, viewportWidth - panelWidth - edgePadding);
            const left = Math.min(Math.max(triggerRect.left, edgePadding), maxLeft);
            const top = opensAbove
                ? Math.max(edgePadding, triggerRect.top - gap - panelHeight)
                : triggerRect.bottom + gap;

            listbox.style.left = `${left}px`;
            listbox.style.top = `${top}px`;
            listbox.style.maxHeight = `${panelHeight}px`;
            listbox.dataset.placement = opensAbove ? 'top' : 'bottom';
        }

        function syncFromSelect() {
            const selectedOption = select.options[select.selectedIndex];
            value.textContent = selectedOption ? selectedOption.textContent.trim() : '';

            options.forEach((option, index) => {
                const selected = selectOptions[index].value === select.value;
                option.setAttribute('aria-selected', selected ? 'true' : 'false');
            });

            trigger.disabled = select.disabled;
            const invalid = select.classList.contains('is-invalid') ||
                select.getAttribute('aria-invalid') === 'true';
            wrapper.classList.toggle('department-dropdown--invalid', invalid);
            if (invalid) {
                trigger.setAttribute('aria-invalid', 'true');
            } else {
                trigger.removeAttribute('aria-invalid');
            }
        }

        let positionTimer = null;
        function schedulePosition() {
            window.setTimeout(positionDropdown, 0);
        }
        function openDropdown(focusLast = false) {
            if (trigger.disabled) {
                return;
            }

            listbox.hidden = false;
            if (positionTimer === null) {
                positionTimer = window.setInterval(positionDropdown, 50);
            }
            trigger.setAttribute('aria-expanded', 'true');
            positionDropdown();
            const selectedIndex = options.findIndex(
                (option) => option.getAttribute('aria-selected') === 'true'
            );
            const focusIndex = selectedIndex < 0
                ? (focusLast ? options.length - 1 : 0)
                : selectedIndex;
            options[focusIndex]?.focus();
            positionDropdown();
        }

        function closeDropdown(restoreFocus = false) {
            listbox.hidden = true;
            if (positionTimer !== null) {
                window.clearInterval(positionTimer);
                positionTimer = null;
            }
            trigger.setAttribute('aria-expanded', 'false');
            delete listbox.dataset.placement;
            if (restoreFocus) {
                trigger.focus();
            }
        }

        function focusOption(direction) {
            const enabledOptions = options.filter((option) => !option.disabled);
            if (enabledOptions.length === 0) {
                return;
            }

            const currentIndex = enabledOptions.indexOf(document.activeElement);
            const nextIndex = currentIndex < 0
                ? 0
                : Math.max(0, Math.min(enabledOptions.length - 1, currentIndex + direction));
            enabledOptions[nextIndex].focus();
        }

        trigger.addEventListener('click', () => {
            if (listbox.hidden) {
                openDropdown();
            } else {
                closeDropdown();
            }
        });

        trigger.addEventListener('keydown', (event) => {
            if (event.key === 'ArrowDown' || event.key === 'ArrowUp') {
                event.preventDefault();
                openDropdown(event.key === 'ArrowUp');
            } else if (event.key === 'Escape' && !listbox.hidden) {
                event.preventDefault();
                event.stopPropagation();
                closeDropdown(true);
            }
        });

        listbox.addEventListener('keydown', (event) => {
            if (event.key === 'ArrowDown') {
                event.preventDefault();
                focusOption(1);
            } else if (event.key === 'ArrowUp') {
                event.preventDefault();
                focusOption(-1);
            } else if (event.key === 'Home') {
                event.preventDefault();
                options.find((option) => !option.disabled)?.focus();
            } else if (event.key === 'End') {
                event.preventDefault();
                [...options].reverse().find((option) => !option.disabled)?.focus();
            } else if (event.key === 'Escape') {
                event.preventDefault();
                event.stopPropagation();
                closeDropdown(true);
            } else if (event.key === 'Enter' || event.key === ' ') {
                event.preventDefault();
                document.activeElement.click();
            } else if (event.key === 'Tab') {
                window.setTimeout(() => closeDropdown(), 0);
            }
        });

        document.addEventListener('pointerdown', (event) => {
            if (!wrapper.contains(event.target) && !listbox.contains(event.target)) {
                closeDropdown();
            }
        });
        document.addEventListener('scroll', schedulePosition, true);
        let scrollAncestor = wrapper.parentElement;
        while (scrollAncestor && scrollAncestor !== document.body) {
            const overflow = window.getComputedStyle(scrollAncestor);
            if (/(auto|scroll|overlay)/.test(`${overflow.overflowX} ${overflow.overflowY}`)) {
                scrollAncestor.addEventListener('scroll', schedulePosition, { passive: true });
            }
            scrollAncestor = scrollAncestor.parentElement;
        }
        window.addEventListener('resize', schedulePosition);

        select.addEventListener('change', syncFromSelect);
        select.addEventListener('input', syncFromSelect);

        if (select.form) {
            select.form.addEventListener('reset', () => {
                window.setTimeout(() => {
                    syncFromSelect();
                    closeDropdown();
                }, 0);
            });
        }

        const observer = new MutationObserver(syncFromSelect);
        observer.observe(select, {
            attributes: true,
            attributeFilter: ['class', 'disabled', 'aria-invalid'],
        });

        syncFromSelect();
    }

    document
        .querySelectorAll('select[data-department-dropdown]')
        .forEach(enhanceDepartmentSelect);
})();