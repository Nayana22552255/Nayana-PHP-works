document.addEventListener('DOMContentLoaded', function(){
const themeToggle=document.getElementById('themeToggle');

if(!themeToggle){
    console.log('Dark Mode Button Not Found');
    return;
}

const savedTheme=localStorage.getItem('theme');

if(savedTheme === 'dark')
{
    document.body.classList.add('dark-mode');
    themeToggle.textContent = '☀️ Light Mode';
}

themeToggle.addEventListener('click',function(){
    document.body.classList.toggle('dark-mode');

    if(document.body.classList.contains('dark-mode'))
    {
        localStorage.setItem('theme','dark');
        themeToggle.textContent='☀️ Light Mode';
    }else {
        localStorage.setItem('theme','light')
        themeToggle.textContent='🌙 Dark Mode';
    }

});
});

