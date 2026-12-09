document.addEventListener('DOMContentLoaded', (event) => {
    let target = document.querySelector('.twitter');
    target.addEventListener("click", openModal, false);
    function openModal(e){
        e.preventDefault();
        let ogurl = document.querySelector("meta[property='og:url']").getAttribute("content");
        let ogtitle = document.querySelector("meta[property='og:title']").getAttribute("content");
        let url = "https://twitter.com/intent/tweet" + "?url=" + encodeURIComponent(ogurl);
        url = url + "&text=" + encodeURIComponent(ogtitle);
        window.open(url, "", "toolbar=0, status=0,width=650, height=360");
    }
});