
let token = "";
let userInfo = [];
let machine = "";
$(document).ready(async function () {
    // อัพเดทสี Navbar ตาม ID 
    let url = window.location.href;
    let pageName = url.split('/').pop().split('.').shift();
    if (!pageName) {
        $(`#index`).addClass('active');
    } else {
        $(`#${pageName}`).addClass('active');
    }
    let type = sessionStorage.getItem('type');
    let Name_Surname = sessionStorage.getItem('Name_Surname');
    token = sessionStorage.getItem('token');
    machine = sessionStorage.getItem('machine');
    userInfo = await getUSer();
    $('#userLabe').text(Name_Surname);
    $('#logoutBtn').on('click', function () {
        sessionStorage.clear();
        window.location.href = 'login.php';
    });
    if (!type || !Name_Surname) {
        window.location.href = 'login.php';
    }
}
);



async function getUSer() {
    const url = '../model/action.php';
    const headers = new Headers();
    if (!token) {
        window.location.href = 'login.php';
    }
    headers.append('Authorization', 'Bearer ' + token);
    headers.append('Content-Type', 'application/json');
    const requestData = {
        // Request body data
        function: 'getUSer',
    };

    const requestOptions = {
        method: 'POST',
        headers: headers,
        body: JSON.stringify(requestData)
    };

    try {
        const response = await fetch(url, requestOptions);
        const status = response.status;
        const data = await response.json();
        console.log(data);
        if (status != 200) {
            window.location.href = 'login.php';
            return data[0];
        }
    } catch (error) {
        // Handle any errors
        console.log('Error:', error);
    }

}

function showAlert(message) {
    const alertModalMessage = document.getElementById('alertModalMessage');
    alertModalMessage.textContent = message;

    const alertModal = new bootstrap.Modal(document.getElementById('alertModal'));
    alertModal.show();
}



