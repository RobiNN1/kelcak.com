document.getElementById('toggle-menu').addEventListener('click', () => {
    document.getElementById('menu').classList.toggle('hidden');
});

let menu = document.getElementById('menu');
let menu_items = menu.querySelectorAll('a');

let page_indicators = document.getElementById('page-indicators');
let page_indicators_items = page_indicators.querySelectorAll('a');

const scroll_to = items => {
    items.forEach(item => {
        item.addEventListener('click', event => {
            event.preventDefault();
            document.querySelector(event.target.getAttribute('href')).scrollIntoView({behavior: 'smooth'});
        });
    });
}

scroll_to(menu_items);
scroll_to(page_indicators_items);

const active_items = (element, items, href) => {
    items.forEach(item => item.classList.remove('active'));
    const link = href.querySelector('[href="#' + element.getAttribute('id') + '"]');

    if (!link.classList.contains('active')) {
        link.classList.add('active')
    }
};

const scrollspy = () => {
    document.querySelectorAll('section').forEach(element => {
        const start_at = element.offsetTop;
        const end_at = start_at + element.offsetHeight;
        let current_position = (document.documentElement.scrollTop || document.body.scrollTop) + menu.offsetHeight;

        if (current_position > start_at && current_position <= end_at) {
            active_items(element, menu_items, menu);
            active_items(element, page_indicators_items, page_indicators);
        }
    });

    // set white bg when scrolling
    let header = document.getElementById('header');

    if (window.scrollY > header.offsetTop) {
        header.classList.add('header');
    } else {
        header.classList.remove('header');
    }
};

scrollspy();
window.addEventListener('scroll', scrollspy);
