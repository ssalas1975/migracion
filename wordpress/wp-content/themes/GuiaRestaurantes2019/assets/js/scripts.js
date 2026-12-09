let botones = document.querySelectorAll('.compartirrrss');
botones.forEach( (ele) => {
    ele.addEventListener('click', function(){
        // console.log('PPPPP', ele.dataset.href);
        // var url = window.location.href;
        window.open(ele.dataset.href,
            'twitter-share-dialog',
            'width=800,height=600'
        );
    });
})