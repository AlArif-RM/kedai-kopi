document.addEventListener('DOMContentLoaded', () => {
    const toggle = document.getElementById('menu-toggle')
    const mobileMenu = document.getElementById('mobile-menu')

    if (toggle && mobileMenu) {
        const links = mobileMenu.querySelectorAll('a')

        toggle.addEventListener('click', () => {
            const isHidden = mobileMenu.classList.toggle('hidden')
            toggle.setAttribute('aria-expanded', String(!isHidden))
        })

        links.forEach((link) => {
            link.addEventListener('click', () => {
                mobileMenu.classList.add('hidden')
                toggle.setAttribute('aria-expanded', 'false')
            })
        })
    }

    const buttons = document.querySelectorAll('.filter-btn')
    const items = document.querySelectorAll('.menu-item')

    buttons.forEach((button) => {
        button.addEventListener('click', () => {
            const category = button.dataset.category

            buttons.forEach((item) => item.dataset.active = 'false')
            button.dataset.active = 'true'

            items.forEach((item) => {
                item.classList.toggle('hidden', category !== 'Semua' && item.dataset.category !== category)
            })
        })
    })
})
