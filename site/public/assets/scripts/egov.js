//filter list EGOV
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

const newCardsHoverAll = [...document.querySelectorAll('.news-card--hover div[class*="col"]:last-child')];
const newCardsHoverContainer = document.querySelector('.news-card--hover__container');

if (newCardsHoverContainer) {
    newCardsHoverAll.forEach(item => {
        item.addEventListener('mouseover', e => {
            newCardsHoverAll.forEach(item => {
                if (item !== e.target) {
                    item.parentElement.parentElement.classList.remove('active');
                }
            });
            item.parentElement.parentElement.classList.add('active');
        });

        item.addEventListener('focus', e => {
            newCardsHoverAll.forEach(item => {
                if (item !== e.target) {
                    item.parentElement.parentElement.classList.remove('active');
                }
            });
            item.parentElement.parentElement.classList.add('active');
        });
    });

    newCardsHoverContainer.addEventListener('mouseout', () => {
        newCardsHoverAll.forEach(item => {
            item.parentElement.parentElement.classList.remove('active');
        });
        newCardsHoverAll[0].parentElement.parentElement.classList.add('active');
    });
}

const copyBtns = [...document.querySelectorAll('.u-copy-btn')];
if (copyBtns.length > 0) {
    copyBtns.forEach(btn =>
        btn.addEventListener('click', e => {
            const targetCopyId = e.target.getAttribute('data-copyID');
            const copyInput = document.getElementById(`${targetCopyId}`);

            e.preventDefault();
            navigator.clipboard.writeText(copyInput.value);
        })
    );
}

//EGOV
const dualList = document.getElementById('dualList');
if (dualList) {
    const listboxAll = document.querySelectorAll('.listbox');
    const btnToRight = document.getElementById('toRight');
    const btnToLeft = document.getElementById('toLeft');
    const btnToRightAll = document.getElementById('btnToRightAll');
    const btnToLeftAll = document.getElementById('toLeftAll');
    const btnMoveUp = document.getElementById('btnMoveUp');
    const btnMoveDown = document.getElementById('btnMoveDown');
    const announce = msg => (document.getElementById('announcer').textContent = msg);

    listboxAll.forEach(list => {
        list.onclick = e => {
            const item = e.target.closest('li');
            if (!item) return;
            if (!e.ctrlKey && !e.metaKey) {
                list.querySelectorAll('li').forEach(li => li.setAttribute('aria-selected', 'false'));
            }
            item.setAttribute('aria-selected', item.getAttribute('aria-selected') === 'false');
        };

        list.onkeydown = e => {
            const items = Array.from(list.querySelectorAll('li'));
            let focused = list.querySelector('.kb-focus') || items[0];
            let idx = items.indexOf(focused);

            if (e.altKey) {
                if (e.key === 'ArrowRight') transfer('right');
                if (e.key === 'ArrowLeft') transfer('left');
                if (e.key === 'ArrowUp') reorder('up');
                if (e.key === 'ArrowDown') reorder('down');
                e.preventDefault();
                return;
            }

            if (e.key === 'ArrowDown' && idx < items.length - 1) idx++;
            if (e.key === 'ArrowUp' && idx > 0) idx--;
            if (e.key === ' ') {
                focused.setAttribute('aria-selected', focused.getAttribute('aria-selected') === 'false');
                e.preventDefault();
            }

            items.forEach(li => li.classList.remove('kb-focus'));
            items[idx].classList.add('kb-focus');
            items[idx].scrollIntoView({
                block: 'nearest'
            });
        };
    });

    const transfer = (dir, all = false) => {
        const from = dir === 'right' ? document.getElementById('availableList') : document.getElementById('selectedList');
        const to = dir === 'right' ? document.getElementById('selectedList') : document.getElementById('availableList');
        const items = all ? Array.from(from.children) : Array.from(from.querySelectorAll('li[aria-selected="true"]'));

        items.forEach(li => {
            li.setAttribute('aria-selected', 'false');
            li.classList.remove('kb-focus');
            to.appendChild(li);
        });
        announce(`${items.length} items moved.`);
    };

    const reorder = dir => {
        const list = document.getElementById('selectedList');
        const selected = list.querySelector('li[aria-selected="true"]');
        if (!selected) return;
        if (dir === 'up' && selected.previousElementSibling) list.insertBefore(selected, selected.previousElementSibling);
        if (dir === 'down' && selected.nextElementSibling) list.insertBefore(selected.nextElementSibling, selected);
        selected.scrollIntoView({
            block: 'nearest'
        });
    };

    btnToRight.addEventListener('click', () => transfer('right'));
    btnToLeft.addEventListener('click', () => transfer('left'));
    btnToRightAll.addEventListener('click', () => transfer('right', true));
    btnToLeftAll.addEventListener('click', () => transfer('left', true));

    btnMoveUp.addEventListener('click', () => reorder('up'));
    btnMoveDown.addEventListener('click', () => reorder('down'));
}

const buttonWithAriaExpanded = [...document.querySelectorAll('button[data-aria-expanded="toggle"]')];
if (buttonWithAriaExpanded.length > 0) {
    buttonWithAriaExpanded.forEach(button => button.addEventListener('click', ariaToggle.bind(this, button)));
}
