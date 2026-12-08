console.log('connected!');

const burger = document.querySelector('.burger');
const navUl = document.querySelector('.nav-ul')
let menuOpen = false;

burger.addEventListener('click', function(event) {
    if (menuOpen === false) {
        navUl.classList.remove('hide');
        menuOpen = true;
    } else {
        navUl.classList.add('hide');
        menuOpen = false;
    }
});