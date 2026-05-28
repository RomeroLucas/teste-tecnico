const closeAjaxContainer = function() {
    event.preventDefault();
    document.getElementById('ajax-container').style.display = 'none';
}

const ajax = {
    mount: function(url) {
        fetch(`actions/${url}`)
            .then(response => response.text())
            .then(html => {
                console.count('Ajax mounted');
                let ajaxContainer = document.getElementById('ajax-container');
                ajaxContainer.style.display = 'flex';
                ajaxContainer.innerHTML = html;
            });
    },
    request: function(url) {
        fetch(`actions/${url}`)
            .then(response => response.json())
            .then(data => {
                console.log(data);
            });
    }
}