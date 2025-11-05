burger = document.querySelector('.burger')
leftnav = document.querySelector('.left-nav')
rightnav = document.querySelector('.right-nav')
navbar = document.querySelector('.navbar')

burger.addEventListener('click', ()=>{
    navbar.classList.toggle('h-nav')
    rightnav.classList.toggle('v-class')
    leftnav.classList.toggle('v-class')
})