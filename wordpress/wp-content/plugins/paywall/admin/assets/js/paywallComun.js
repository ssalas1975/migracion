document.addEventListener('DOMContentLoaded', function(){
    let extra = document.querySelector('#extra');
    let registerUser = document.querySelector('#registerUser');
    extra.addEventListener('click', function(){
        registerUser.checked = false;
    }); 
    registerUser.addEventListener('click', function(){
        extra.checked = false;
    });
});