$(document).ready(app);
async function app() {
    $('.overlay').hide();
    sessionStorage.clear();
    $('#error-msg').hide();
}
$('#logInBtn').on('click', login)
async function login() {
    $('.overlay').show();
    let machine = $('#machine').val();
    if (machine == '') {
        $('#error-msg').show();
        $('.overlay').hide();
        return;
    }
    const url = '../model/action.php';
    const headers = new Headers();
    headers.append('Content-Type', 'application/json');
    let username = $('#username').val();
    let password = $('#password').val();
    const requestData = {
        // Request body data
        function: 'login',
        username,
        password
    };

    const requestOptions = {
        method: 'POST',
        headers: headers,
        body: JSON.stringify(requestData)
    };
    console.log(JSON.stringify(requestData));
    try {
        const response = await fetch(url, requestOptions);
        const status = response.status;
        const data = await response.json();

        if (status != 200) {
            $('#error-msg').show();
            $('.overlay').hide();
            return;
        }
        sessionStorage.setItem('user', data.user_ID);
        sessionStorage.setItem('type', data.user_type);
        sessionStorage.setItem('Name_Surname', data.name_user);
        sessionStorage.setItem('token', data.token);
        sessionStorage.setItem('machine', machine);
        window.location.href = 'index.php';
    } catch (error) {
        // Handle any errors
        console.log('Error:', error);
    }
}