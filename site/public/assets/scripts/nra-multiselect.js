const multiselectDropDown = document.getElementById('multiselectDropDownBtn');
if (multiselectDropDown) {
    const checkboxes = document.querySelectorAll('.multiselect-checkbox');
    const checkAll = document.getElementById('multiselectAll');
    const multiselectCounter = document.getElementById('multiselectCount');
    const multiselectCounterWrapper = document.getElementById('accessible-counter-region');
    const multiselectClear = document.getElementById('multiselectClear');
    const multiselectWrapper = document.querySelector('.multiselect__menu');
    const resultGroups = document.querySelectorAll('.multiselect-result');

    checkboxes.forEach(checkbox => {
        checkbox.addEventListener('change', e => {
            updateCounter();
            filterSelect();
        });
    });
    updateCounter();
    if (checkAll.checked) {
        allChecked();
    }

    checkAll.addEventListener('change', allChecked);

    function allChecked() {
        checkboxes.forEach(checkbox => {
            checkbox.checked = checkAll.checked;
        });
        updateCounter();
    }

    multiselectClear.addEventListener('click', function (e) {
        e.stopPropagation();
        checkboxes.forEach(checkbox => (checkbox.checked = false));
        checkAll.checked = false;
        updateCounter();
    });

    multiselectDropDown.addEventListener('click', function (e) {
        e.stopPropagation();
        const isExpanded = multiselectDropDown.getAttribute('aria-expanded') === 'true';

        if (!isExpanded) {
            multiselectDropDown.setAttribute('aria-expanded', 'true');
            document.addEventListener('click', closeMenuOnOutside);
        } else {
            multiselectDropDown.setAttribute('aria-expanded', 'false');
            document.removeEventListener('click', closeMenuOnOutside);
        }
    });

    function allChecked() {
        checkboxes.forEach(checkbox => {
            checkbox.checked = checkAll.checked;
        });
        updateCounter();
    }

    function updateCounter() {
        const checkedCount = document.querySelectorAll('.multiselect-checkbox:checked').length;
        multiselectCounter.textContent = checkedCount;

        if (checkedCount > 0) {
            multiselectCounterWrapper.classList.remove('d-none');
        } else {
            if (document.activeElement === multiselectClear) {
                multiselectDropDown.focus();
            }
            multiselectCounterWrapper.classList.add('d-none');
        }

        // checkAll.checked = checkedCount === checkboxes.length;
        filterSelect();
    }

    function filterSelect() {
        const checkedIds = [...checkboxes].filter(cb => cb.checked).map(cb => cb.id);

        resultGroups.forEach(group => {
            const groupType = group.getAttribute('data-group');

            if (checkedIds.length === 0 || checkAll.checked) {
                group.classList.remove('d-none');
            } else {
                if (checkedIds.includes(groupType)) {
                    group.classList.remove('d-none');
                } else {
                    group.classList.add('d-none');
                }
            }
        });
    }

    function closeMenuOnOutside(e) {
        if (multiselectWrapper && !multiselectWrapper.contains(e.target)) {
            ariaToggle(multiselectDropDown);
            document.removeEventListener('click', closeMenuOnOutside);
        }
    }
}

const toggleContentBtn = [...document.querySelectorAll('.toggle-content__btn')];
if (toggleContentBtn.length > 0) {
    toggleContentBtn.forEach(btn =>
        btn.addEventListener('click', () => {
            const toggleContainer = btn.previousElementSibling;
            ariaToggle(btn);

            if (btn.getAttribute('aria-expanded') === 'true') {
                btn.querySelector('span:first-child').innerText = 'Скрий всички';

                toggleContainer.querySelector('a').focus();
            }

            if (btn.getAttribute('aria-expanded') === 'false') {
                btn.querySelector('span:first-child').innerText = 'Всички';
            }
        })
    );
}

const pageSearch = document.querySelector('div.page-search');
if (pageSearch) {
    const searchInput = pageSearch.querySelector('#searchInput');
    const filterList = document.querySelector('.filter-list');
    const filterListElm = filterList.querySelectorAll('li');

    if (filterList) {
        searchInput.addEventListener('input', () => {
            const searchQuery = searchInput.value.toLowerCase();
            filterListElm.forEach(item => {
                const linkText = item.textContent.toLowerCase();

                if (linkText.includes(searchQuery)) {
                    item.classList.remove('d-none');
                } else {
                    item.classList.add('d-none');
                }
            });
        });
    }
}
